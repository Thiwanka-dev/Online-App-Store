const box = document.getElementById('check');

box.addEventListener('change' , () => {
    if (document.getElementById('pwd').getAttribute('type') == 'password') {
        document.getElementById('pwd').setAttribute('type' , 'text');
    }
    else if (document.getElementById('pwd').getAttribute('type') == 'text') {
        document.getElementById('pwd').setAttribute('type' , 'password');
    }
});

