import glob

files = glob.glob('c:/xampp/htdocs/ssp-project/resources/views/pages/*.blade.php')

for file in files:
    if file.endswith('home.blade.php') or file.endswith('about.blade.php') or file.endswith('cart.blade.php') or file.endswith('checkout.blade.php') or file.endswith('categories.blade.php') or file.endswith('favorites.blade.php') or file.endswith('product-details.blade.php'):
        continue
    
    with open(file, 'r', encoding='utf-8') as f:
        content = f.read()
    
    # Fix the double style issue
    if 'style="cursor:pointer;" src="/images/' in content:
        content = content.replace('style="cursor:pointer;" src="/images/', 'src="/images/')
        content = content.replace('style="width:100%;', 'style="cursor:pointer; width:100%;')
        
        with open(file, 'w', encoding='utf-8') as f:
            f.write(content)

print('Done fixing JS styles')
