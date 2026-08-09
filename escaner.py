import sys
from collections import deque
from datetime import datetime
from playwright.sync_api import sync_playwright

class EscanerLaravelLivewire:
    def __init__(self, url_inicial: str):
        self.url_inicial = url_inicial
        self.historial_rutas = deque(maxlen=15)
        self.alerta_activa = False

    def registrar_evento(self, tipo: str, detalle: str, es_alerta: bool = False):
        timestamp = datetime.now().strftime("%H:%M:%S.%f")[:-3]
        prefix = "🚨 [ALERTA]" if es_alerta else f"ℹ️ [{tipo}]"
        print(f"[{timestamp}] {prefix} {detalle}")

    def evaluar_bucle_spa(self):
        ahora = datetime.now().timestamp()
        cambios_recientes = [item for item in self.historial_rutas if ahora - item['time'] < 1.5]
        
        if len(cambios_recientes) >= 3 and not self.alerta_activa:
            self.alerta_activa = True
            print("\n" + "="*70)
            print("🚨 ALERTA: REBOTE DE RUTAS / BUCLE SPA DETECTADO 🚨")
            print("El sistema está cambiando de URL rápidamente mediante History API / Livewire:")
            for elem in cambios_recientes:
                print(f"   ⏱️ {elem['timestamp']} -> [{elem['origen']}] URL: {elem['url']}")
            print("="*70 + "\n")
            self.alerta_activa = False

    def iniciar(self):
        print(f"🚀 Iniciando Escáner para Livewire v3 en: {self.url_inicial}")
        print("🔍 Monitoreando tráfico en tiempo real... (Presiona Ctrl+C en esta terminal para detener)\n")

        with sync_playwright() as p:
            navegador = p.chromium.launch(headless=False)
            contexto = navegador.new_context()

            # Callback invocado desde el cliente JS hacia Python
            def js_history_callback(data):
                url = data.get('url', '')
                tipo = data.get('type', '')
                ahora = datetime.now().timestamp()
                ts_str = datetime.now().strftime("%H:%M:%S.%f")[:-3]
                
                self.historial_rutas.append({
                    'time': ahora,
                    'timestamp': ts_str,
                    'url': url,
                    'origen': f"HistoryAPI:{tipo}"
                })
                self.registrar_evento("HISTORY_API", f"Acción: {tipo} ---> URL: {url}")
                self.evaluar_bucle_spa()

            # Exponer la función al contexto global de Playwright
            contexto.expose_function("pw_report_history", js_history_callback)

            # Inyectar interceptor de History API
            script_history_interceptor = """
            (() => {
                if (window.__pw_history_injected) return;
                window.__pw_history_injected = true;

                const triggerHistoryEvent = (type, url) => {
                    if (window.pw_report_history) {
                        window.pw_report_history({ type: type, url: url || window.location.href }).catch(() => {});
                    }
                };

                const origPushState = history.pushState;
                history.pushState = function(...args) {
                    const result = origPushState.apply(this, args);
                    triggerHistoryEvent('pushState', args[2]);
                    return result;
                };

                const origReplaceState = history.replaceState;
                history.replaceState = function(...args) {
                    const result = origReplaceState.apply(this, args);
                    triggerHistoryEvent('replaceState', args[2]);
                    return result;
                };

                window.addEventListener('popstate', () => {
                    triggerHistoryEvent('popstate', window.location.href);
                });
            })();
            """
            contexto.add_init_script(script_history_interceptor)

            pagina = contexto.new_page()

            # 1. Monitoreo de Respuestas de Red (HTTP / AJAX / Livewire)
            def on_response(response):
                req = response.request
                resource_type = req.resource_type
                status = response.status
                url = response.url

                # Capturar solicitudes AJAX de Livewire / Fetch
                if resource_type in ["fetch", "xhr"]:
                    headers_req = req.headers
                    headers_res = response.headers

                    is_livewire = "x-livewire" in headers_req or "x-livewire" in headers_res
                    lw_redirect = headers_res.get("x-livewire-navigate") or headers_res.get("x-livewire-redirect")

                    if is_livewire or "livewire" in url:
                        self.registrar_evento("LIVEWIRE_AJAX", f"[{status}] {url}")

                    if lw_redirect:
                        self.registrar_evento("LW_REDIRECT_HEADER", f"{url} ---> Redirige a: {lw_redirect}", es_alerta=True)

                    if status in [419, 401, 500]:
                        msg = f"ERROR HTTP {status} en AJAX/Livewire: {url}"
                        if status == 419:
                            msg += " (CSRF Token Expirado / Sesión Inválida)"
                        self.registrar_evento("HTTP_ERROR", msg, es_alerta=True)

                # Capturar redirecciones tradicionales HTTP 3xx
                elif resource_type == "document":
                    if status in [301, 302, 303, 307, 308]:
                        location = response.headers.get("location", "Desconocida")
                        self.registrar_evento("HTTP_3XX", f"[{status}] {url} ---> {location}")
                    else:
                        self.registrar_evento("DOCUMENT", f"[{status}] {url}")

            # 2. Captura de Errores en la Consola del Navegador
            def on_console(msg):
                if msg.type in ["error", "warning"]:
                    text = msg.text
                    if any(k in text for k in ["Livewire", "Alpine", "Uncaught", "CSRF", "419"]):
                        self.registrar_evento("CONSOLE_JS", f"[{msg.type.upper()}] {text}", es_alerta=(msg.type == "error"))

            def on_pageerror(exc):
                self.registrar_evento("EXCEPCION_UNCAUGHT", f"{exc}", es_alerta=True)

            pagina.on("response", on_response)
            pagina.on("console", on_console)
            pagina.on("pageerror", on_pageerror)

            try:
                print("🌐 Cargando aplicación inicial...")
                pagina.goto(self.url_inicial, timeout=15000)
                print("\n✅ Escáner activo. Realiza la actualización de registros en el navegador.\n")
                
                # BUCLE PRINCIPAL: Usa wait_for_timeout para permitir a Playwright procesar los eventos
                while True:
                    pagina.wait_for_timeout(500)

            except KeyboardInterrupt:
                print("\n🛑 Escáner detenido por el usuario.")
            except Exception as e:
                print(f"\n💥 Excepción en el escáner: {e}")
            finally:
                navegador.close()
                sys.exit(0)

if __name__ == "__main__":
    escanear = EscanerLaravelLivewire("http://127.0.0.1:8000")
    escanear.iniciar()