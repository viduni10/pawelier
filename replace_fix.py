import re, glob

files = glob.glob('c:/xampp/htdocs/ssp-project/resources/views/pages/*.blade.php')

for file in files:
    if file.endswith('home.blade.php') or file.endswith('about.blade.php') or file.endswith('cart.blade.php') or file.endswith('checkout.blade.php') or file.endswith('categories.blade.php'):
        continue
    with open(file, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Remove Add to Cart block
    # It looks like:
    # <a href="{{ route('cart.add', [ ... ]) }}" style="...">
    #     Add to Cart
    # </a>
    pattern_cart = r'<a href="\{\{\s*route\(\'cart\.add\'.*?\]\)\s*\}\}"[^>]*>\s*Add to Cart\s*</a>\n?'
    content = re.sub(pattern_cart, '', content, flags=re.DOTALL)
    
    with open(file, 'w', encoding='utf-8') as f:
        f.write(content)

print('Done')
