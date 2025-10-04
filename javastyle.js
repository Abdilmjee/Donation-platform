let btn=document.getElementById('sbtn');
window.onscroll = function (){
    if(scrollY>= 300){
        btn.style.display='block';
    }else{
        btn.style.display='none';
    }
}


btn.onclick = function(){
    
    scroll({
        left:0,
        top: 0,
        behavior:"smooth",

    });
}



document.addEventListener('DOMContentLoaded', function() {
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    
    hamburger.addEventListener('click', function() {
        this.classList.toggle('active');
        navLinks.classList.toggle('active');
        
        // إغلاق القائمة عند النقر على رابط
        document.querySelectorAll('.nav-links a').forEach(link => {
            link.addEventListener('click', () => {
                hamburger.classList.remove('active');
                navLinks.classList.remove('active');
            });
        });
    });
});