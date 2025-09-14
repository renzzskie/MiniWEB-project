const elementPanjang = document.getElementById('pjg');
const elementLebar = document.getElementById('lbr');
const elementHasil = document.getElementById('hsl');

document.getElementById('htng')
    .addEventListener('click', function() {
        let hasil = elementPanjang.value * elementLebar.value;
        elementHasil.textContent = "Hasil : " + hasil;
    });