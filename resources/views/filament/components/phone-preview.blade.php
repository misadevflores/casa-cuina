<div style="background-color: #f9fafb; padding: 20px; border-radius: 12px; display: flex; justify-content: center;">

    <div
        style="width: 260px; height: 520px; background-color: #000; border-radius: 40px; border: 8px solid #1a1a1a; position: relative; box-shadow: 0 20px 25px -5px rgba(0,0,0,0.1); overflow: hidden;">

        <div
            style="background-color: #ffffff; height: 100%; width: 100%; display: flex; flex-direction: column; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;">

            <div
                style="background: linear-gradient(135deg, #ff8a00, #ff4d00); height: 80px; width: 100%; position: relative; flex-shrink: 0;">
                <img src="https://form-reserva.vercel.app/logo.png"
                    style="position: absolute; bottom: -30px; left: 50%; transform: translateX(-50%); width: 60px; height: 60px; border-radius: 50%; border: 3px solid white; background: white; object-fit: cover;">
            </div>

            <div style="margin-top: 40px; padding: 15px; text-align: center;">
                <h3
                    style="margin: 0; font-size: 14px; font-weight: 800; color: #111; text-transform: uppercase; letter-spacing: 0.5px;">
                    {{ $getContainer()->getComponent('title')?->getState() ?: 'CASA QUINA' }}
                </h3>
                <p style="margin: 4px 0 15px 0; font-size: 9px; color: #888; letter-spacing: 1px;">SANTA CRUZ • BOLIVIA
                </p>

                <div style="
                    margin-bottom: 10px;
                    padding: 12px 15px; 
                    border-radius: 10px; 
                    border: 1px solid #eee; 
                    display: flex; 
                    justify-content: space-between; 
                    align-items: center;
                    {{ $getContainer()->getComponent('variant')?->getState() === 'black' ? 'background-color: #000; color: #fff;' : 'background-color: #fff; color: #000;' }}
                ">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 14px;">📅</span>
                        <span style="font-size: 11px; font-weight: 600;">Reservar ahora</span>
                    </div>
                    <span style="font-size: 14px; font-weight: bold;">›</span>
                </div>

                <div
                    style="padding: 12px 15px; border-radius: 10px; border: 1px solid #f3f3f3; background-color: #fafafa; display: flex; justify-content: space-between; align-items: center; color: #bbb; margin-bottom: 8px;">
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <span style="font-size: 14px; filter: grayscale(1);">📖</span>
                        <span style="font-size: 11px;">Menú Digital</span>
                    </div>
                    <span style="font-size: 14px;">›</span>
                </div>
            </div>

            <div style="margin-top: auto; padding-bottom: 20px; text-align: center;">
                <span
                    style="font-size: 8px; color: #ddd; font-weight: 900; letter-spacing: 3px; text-transform: uppercase;">CASA
                    QUINA</span>
            </div>
        </div>
    </div>
</div>
