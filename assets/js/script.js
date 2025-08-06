
// Función para mostrar el modal con el nombre y precio del producto
function mostrarMenu(nombre, precio) {
    // Cambia el contenido del modal
    document.getElementById("productoNombre").textContent = nombre;
    document.getElementById("productoPrecio").textContent = precio;
    
    // Muestra el modal
    document.getElementById("menuModal").style.display = "block";
}

// Función para cerrar el modal
function cerrarMenu() {
    document.getElementById("menuModal").style.display = "none";
}

// Función para agregar el producto al carrito
function agregarAlCarrito() {
    const cantidad = document.getElementById("cantidad").value;
    const producto = document.getElementById("productoNombre").textContent;
    const precio = document.getElementById("productoPrecio").textContent;
    
    // Aquí podrías añadir código para agregar al carrito de compras
    //alert(Producto: ${producto}\nCantidad: ${cantidad}\nTotal: $${precio * cantidad});
    
    // Cerrar el modal después de agregar al carrito
    cerrarMenu();
}

function enviado(){
    guardar.reset();
    return false;
}

// función que habilita la clase CSS con el hover 
function enableCellSelector() {
    // obteniendo celdas de la tabla HTML
    const td = table.querySelectorAll('td');
    for(let i = 0, j = td.length; i < j; i++) {
        //aplicando la clase css a las celdas 
        td[i].classList.add('td-hover');
    }
}

// función que deshabilita la clase CSS con el hover
function disableCellSelector() {
    const td = table.querySelectorAll('td');
    for(let i = 0, j = td.length; i < j; i++) {
        // removiendo clase css a las celdas
        td[i].classList.remove('td-hover');
    }
}