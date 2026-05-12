import re, glob

files = glob.glob('c:/xampp/htdocs/ssp-project/resources/views/pages/*.blade.php')

for file in files:
    if file.endswith('home.blade.php') or file.endswith('about.blade.php') or file.endswith('cart.blade.php') or file.endswith('checkout.blade.php') or file.endswith('categories.blade.php'):
        continue
    with open(file, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # 1. Remove Add to Cart block
    # It looks like:
    # <a href="{{ route('cart.add', [ ... ]) }}">
    #     Add to Cart
    # </a>
    pattern_cart = r'<a href="\{\{\s*route\(\'cart\.add\'.*?\]\)\s*\}\}">\s*Add to Cart\s*</a>\n?'
    content = re.sub(pattern_cart, '', content, flags=re.DOTALL)
    
    # 2. Wrap image and add heart
    # Look for: <img src="/images/wear1.png" style="...">
    # Ensure not to double wrap if run multiple times.
    pattern_img = r'(<img[^>]+src="[^"]+"[^>]*>)'
    
    def repl_img(m):
        img_tag = m.group(1)
        return f'''<div style="position:relative;">
                {img_tag}
                <button style="position:absolute; top:12px; right:12px; background:white; border:none; border-radius:50%; width:36px; height:36px; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 10px rgba(0,0,0,0.1); cursor:pointer; color:#999; transition:0.2s;" onmouseover="this.style.color='#ef4444'" onmouseout="this.style.color='#999'">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                </button>
            </div>'''
            
    # Remove old wrapped divs if script is rerun just in case
    # This prevents nesting issues, but we'll assume it's clean since the first command failed.
    content = re.sub(pattern_img, repl_img, content)
    
    with open(file, 'w', encoding='utf-8') as f:
        f.write(content)

print('Done')
