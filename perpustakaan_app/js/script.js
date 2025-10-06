document.addEventListener('DOMContentLoaded', function() {
    const menuItems = document.querySelectorAll('.menu-item');
    const contentSections = document.querySelectorAll('.content-section');

    menuItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault(); 
       
            menuItems.forEach(m => m.classList.remove('active'));
            this.classList.add('active');

            const targetId = this.getAttribute('data-content');
            
            contentSections.forEach(c => c.style.display = 'none');
            
            const targetContent = document.getElementById(targetId);
            if (targetContent) {
                targetContent.style.display = 'block';
                
              
                console.log(`Halaman '${targetId}' berhasil dimuat. Siap untuk operasi CRUD.`);
            }
        });
    });
});