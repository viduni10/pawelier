import glob, re

files = glob.glob('c:/xampp/htdocs/ssp-project/resources/views/pages/*.blade.php')

new_js = r"""<script>
function goToProductDetails(element) {
    var card = element;
    while(card && !card.querySelector('h3')) {
        card = card.parentElement;
    }
    var img = card.querySelector('img').getAttribute('src');
    var name = card.querySelector('h3').innerText.trim();
    var priceElement = card.querySelector('h3').nextElementSibling;
    var priceText = priceElement ? priceElement.innerText.trim() : '0';
    
    var price = priceText.replace(/[^0-9.]/g, '');
    var currency = priceText.replace(/[0-9.\s]/g, '').trim();
    if(!currency) currency = 'Rs.'; // fallback
    
    var url = '{{ route("product.details") }}' + '?name=' + encodeURIComponent(name) + '&price=' + encodeURIComponent(price) + '&currency=' + encodeURIComponent(currency) + '&image=' + encodeURIComponent(img);
    window.location.href = url;
}
</script>"""

for file in files:
    if file.endswith('product-details.blade.php') or file.endswith('home.blade.php') or file.endswith('about.blade.php') or file.endswith('cart.blade.php') or file.endswith('checkout.blade.php') or file.endswith('categories.blade.php') or file.endswith('favorites.blade.php'):
        continue
        
    with open(file, 'r', encoding='utf-8') as f:
        content = f.read()
        
    pattern = r'<script>\s*function goToProductDetails.*?<\/script>'
    
    match = re.search(pattern, content, re.DOTALL)
    if match:
        content = content[:match.start()] + new_js + content[match.end():]
        
        with open(file, 'w', encoding='utf-8') as f:
            f.write(content)

print('Done fixing JS')
