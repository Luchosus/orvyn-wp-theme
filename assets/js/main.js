function calcular() {
    const bruto = document.getElementById('bruto').value;
    const liquido = bruto * 0.8; // cálculo simple
    document.getElementById('resultado').innerText = "Sueldo líquido: $" + liquido;
}
