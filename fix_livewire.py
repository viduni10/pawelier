import glob
import re

files = glob.glob('c:/xampp/htdocs/ssp-project/app/Livewire/*.php')

for file in files:
    with open(file, 'r', encoding='utf-8') as f:
        content = f.read()
        
    content = content.replace("return view('livewire.contact-page');", "return view('livewire.contact-page')->layout('layouts.app');")
    content = content.replace("return view('livewire.faq-page');", "return view('livewire.faq-page')->layout('layouts.app');")
    content = content.replace("return view('livewire.store-locator-page');", "return view('livewire.store-locator-page')->layout('layouts.app');")
    content = content.replace("return view('livewire.size-guide-page');", "return view('livewire.size-guide-page')->layout('layouts.app');")
    content = content.replace("return view('livewire.track-order-page');", "return view('livewire.track-order-page')->layout('layouts.app');")
    content = content.replace("return view('livewire.blog-page');", "return view('livewire.blog-page')->layout('layouts.app');")

    with open(file, 'w', encoding='utf-8') as f:
        f.write(content)
        
print("Updated all livewire components to use layout('layouts.app')")
