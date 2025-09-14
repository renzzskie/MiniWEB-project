document.getElementById('htng')
    .addEventListener('click', function() {
        alert('Button clicked!');
    });

const elementPanjang = document.getElementById('pjg');
const elemetLebar = document.getElementById('lbr');
const elemnetHasil = document.getElementById('hsl');

document.addEventListener('input', function() {
    console.log('panjang\n', panjang.value);
    console.log('lebar\n', lebar.value);

    let hasil = panjang.value * lebar.value;
    hasil.textContent = "Hasil : " + hasil;
});