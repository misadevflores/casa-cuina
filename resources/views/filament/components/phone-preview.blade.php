<div style="background-color: #f9fafb; padding: 20px; border-radius: 12px; display: flex; justify-content: center;">
    <div style="width: 320px; height: 600px; background-color: #000; border-radius: 40px; border: 8px solid #1a1a1a; position: relative; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); overflow: hidden;">
        <div style="background-image: url('https://lh3.googleusercontent.com/aida-public/AB6AXuB0PeaTjYX5dSeoUom2vUPbYBIS-ZOS7LwDwJzIZoErI_zL7zJqoxQyABB936z5fnoyBWAQMJRuutKi_yQxS9Bo4XJHVIUovvrg8Hc5r2a-4npr-r8-jEwPigTFL2mxa1rf3E7HtQXOEvf6KwKJtQkCRpOX-VohdQIezLI40bJID9R_THzuzat4bfR-OY4Us3g0Y1C3VIn8JJolql9dbn53muS_wHIoXQRJat-7CwQYrxA8awIrrWWEx3f7GpXyGYxlTLCxM_bSJsjE'); background-size: cover; background-position: center; height: 100%; width: 100%; display: flex; flex-direction: column; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; color: white;">
            <div style="text-align: center; margin-top: 40px;">
                <h1 style="font-family: serif; font-size: 28px; font-weight: bold; color: white; margin: 0;">CASA QUINA</h1>
                <hr style="border: 0; border-top: 1px solid white; width: 60%; margin: 10px auto;">
                <p style="font-size: 12px; color: white; margin: 0;">SANTA CRUZ • BOLIVIA</p>
                <hr style="border: 0; border-top: 1px solid white; width: 60%; margin: 10px auto;">
            </div>
            <div style="margin-top: 20px; padding: 20px; flex: 1; overflow-y: auto;">
                <div style="display: flex; flex-direction: column; gap: 16px;">
                    <a href="{{ $url ?? '#' }}" style="text-decoration: none; display: block;">
                        <div style="background: rgba(255, 255, 255, 0.1); backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.2); border-radius: 20px; padding: 16px; display: flex; align-items: center; justify-content: space-between; @if($variant === 'black') opacity: 0.5; @endif">
                            <div style="font-weight: bold; color: white;">
                                {{ $title ?? 'Título del Link' }}
                            </div>
                            <div style="width: 30px; height: 30px; background: rgba(255, 255, 255, 0.2); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-arrow-right" style="color: white; font-size: 14px;"></i>
                            </div>
                        </div>
                    </a>
                </div>
                <div style="margin-top: 40px; text-align: center;">
                    <div style="display: flex; justify-content: center; gap: 15px; margin-bottom: 20px;">
                        <div style="width: 35px; height: 35px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fab fa-instagram" style="color: white; font-size: 16px;"></i>
                        </div>
                        <div style="width: 35px; height: 35px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fab fa-whatsapp" style="color: white; font-size: 16px;"></i>
                        </div>
                        <div style="width: 35px; height: 35px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="fas fa-map-marker-alt" style="color: white; font-size: 16px;"></i>
                        </div>
                    </div>
                    <p style="margin: 0; font-size: 10px; color: rgba(255, 255, 255, 0.5);">SANTA CRUZ • BOLIVIA</p>
                </div>
            </div>
        </div>
    </div>
</div>
