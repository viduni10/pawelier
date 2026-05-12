<div>
    <section style="padding:100px 20px 80px; background:#faf7f5; min-height: 80vh;">
        <div style="max-width:600px; margin:auto; text-align:center;">
            <h1 style="font-size:36px; letter-spacing:2px; font-family:serif; margin-bottom:20px;">TRACK ORDER</h1>
            <p style="color:#666; margin-bottom:40px;">Enter your order number and email address to see the latest update on your shipment.</p>
            
            <div style="background:white; padding:40px; border-radius:24px; box-shadow:0 10px 30px rgba(0,0,0,0.05); text-align:left;">
                <form wire:submit.prevent="track" style="display:flex; flex-direction:column; gap:20px;">
                    <div>
                        <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Order Number</label>
                        <input type="text" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none;" placeholder="e.g. #10042">
                    </div>
                    <div>
                        <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Email Address</label>
                        <input type="email" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none;" placeholder="Your Email">
                    </div>
                    <button type="submit" style="background:black; color:white; padding:16px; border:none; border-radius:12px; font-weight:bold; cursor:pointer; letter-spacing:2px; margin-top:10px;">TRACK NOW</button>
                </form>
            </div>
        </div>
    </section>
</div>
