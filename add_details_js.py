import glob

files = glob.glob('c:/xampp/htdocs/ssp-project/resources/views/pages/*.blade.php')

js_code = """
<script>
function goToProductDetails(element) {
    var card = element;
    while(card && !card.querySelector('h3')) {
        card = card.parentElement;
    }
    var img = card.querySelector('img').getAttribute('src');
    var name = card.querySelector('h3').innerText.trim();
    var priceElement = card.querySelector('h3').nextElementSibling;
    var price = priceElement ? priceElement.innerText.trim().replace(/[^0-9.]/g, '') : '0';
    
    var url = '{{ route("product.details") }}' + '?name=' + encodeURIComponent(name) + '&price=' + encodeURIComponent(price) + '&image=' + encodeURIComponent(img);
    window.location.href = url;
}
</script>
"""

for file in files:
    if file.endswith('home.blade.php') or file.endswith('about.blade.php') or file.endswith('cart.blade.php') or file.endswith('checkout.blade.php') or file.endswith('categories.blade.php') or file.endswith('favorites.blade.php') or file.endswith('product-details.blade.php'):
        continue
    
    with open(file, 'r', encoding='utf-8') as f:
        content = f.read()
    
    if 'goToProductDetails' not in content:
        # Add onclick to img
        content = content.replace('<img src="/images/', '<img onclick="goToProductDetails(this)" style="cursor:pointer;" src="/images/')
        content = content.replace('<h3 style="', '<h3 onclick="goToProductDetails(this)" style="cursor:pointer; ')
        
        # Add script before @endsection
        content = content.replace('@endsection', js_code + '\n@endsection')
        
        with open(file, 'w', encoding='utf-8') as f:
            f.write(content)

print('Done adding product details JS')
