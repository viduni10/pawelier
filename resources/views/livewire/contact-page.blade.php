<div>
    <section style="padding:100px 20px 80px; background:#faf7f5; min-height: 80vh;">
        <div style="max-width:800px; margin:auto; text-align:center;">
            <h1 style="font-size:36px; letter-spacing:2px; font-family:serif; margin-bottom:20px;">CONTACT US</h1>
            <p style="color:#666; margin-bottom:40px;">Have a question? We'd love to hear from you. Send us a message and we'll respond as soon as possible.</p>
            
            <div style="background:white; padding:40px; border-radius:24px; box-shadow:0 10px 30px rgba(0,0,0,0.05); text-align:left;">
                <form wire:submit.prevent="submit" style="display:flex; flex-direction:column; gap:20px;">
                    <div>
                        <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Name</label>
                        <input type="text" wire:model="name" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none;" placeholder="Your Name">
                    </div>
                    <div>
                        <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Email</label>
                        <input type="email" wire:model="email" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none;" placeholder="Your Email">
                    </div>
                    <div>
                        <label style="display:block; font-size:14px; font-weight:bold; color:#555; margin-bottom:8px;">Message</label>
                        <textarea wire:model="message" rows="5" style="width:100%; padding:14px; border:1px solid #ddd; border-radius:12px; outline:none;" placeholder="How can we help?"></textarea>
                    </div>
                    <button type="submit" style="background:#ff784f; color:white; padding:16px; border:none; border-radius:12px; font-weight:bold; cursor:pointer;">SEND MESSAGE</button>
                </form>
            </div>
        </div>
    </section>
</div>
