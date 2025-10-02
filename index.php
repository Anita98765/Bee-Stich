<?php
session_start();
$usuario = $_SESSION['usuario'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1.0">
  <title>BeeStich - "Un punto a la vez"</title>

  <!-- Fuentes y estilos -->
  <link href="https://fonts.googleapis.com/css2?family=Fredoka+One&family=Quicksand&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

  <style>
    body {
      font-family: 'Quicksand', sans-serif;
      background-color: #fdfdfd;
      margin: 0;
      padding: 0;
    }

    /* Header */
    header.navbar {
      background: #fff;
      box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    }
    header nav a {
      text-decoration: none;
      color: #444;
      font-weight: 500;
      transition: color .3s;
    }
    header nav a:hover {
      color: #ff9d00;
    }

    /* Hero */
    .hero {
      background: linear-gradient(135deg, #ffbe76, #ff9d00);
      color: white;
      padding: 80px 20px;
      text-align: center;
      animation: fadeIn 1s ease-in;
    }
    .hero h2 {
      font-family: 'Fredoka One', cursive;
      font-size: 2.5rem;
    }
    @keyframes fadeIn {
      from { opacity: 0; transform: translateY(-10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Productos */
    .product-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 20px;
      padding: 40px;
    }
    .product {
      background: #fff;
      border-radius: 16px;
      padding: 15px;
      text-align: center;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      transition: transform .3s, box-shadow .3s;
    }
    .product:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 18px rgba(0,0,0,0.2);
    }
    .product img {
      max-width: 100%;
      border-radius: 12px;
      margin-bottom: 10px;
    }
    .product h2 {
      font-size: 1.2rem;
      margin-bottom: 8px;
      font-weight: bold;
      color: #333;
    }
    .product-price {
      font-weight: bold;
      color: #ff9d00;
      margin-bottom: 8px;
    }
    .product .custom-text {
      width: 100%;
      border: 1px solid #ddd;
      border-radius: 8px;
      padding: 6px;
      margin-bottom: 10px;
      resize: none;
      font-size: .9rem;
    }
    .add-to-cart {
      background: #ff9d00;
      border: none;
      padding: 8px 14px;
      border-radius: 10px;
      color: white;
      font-weight: bold;
      cursor: pointer;
      transition: background .3s;
    }
    .add-to-cart:hover {
      background: #e67e22;
    }

    /* Footer */
    .footer {
      background: #333;
      color: white;
      padding: 30px 20px;
      text-align: center;
    }
    .footer .redes-sociales a {
      color: white;
      font-size: 1.5rem;
      margin: 0 10px;
      transition: transform .3s, color .3s;
    }
    .footer .redes-sociales a:hover {
      color: #ff9d00;
      transform: scale(1.2);
    }
  </style>
</head>
<body>
  <!-- Header -->
  <header class="navbar sticky-top p-3">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="index.php" class="navbar-brand d-flex align-items-center">
        <img src="logo.png" alt="Abeja logo" style="height: 60px;" class="me-2" />
        <span class="fw-bold fs-4">BeeStich</span>
      </a>
      <nav class="d-flex align-items-center gap-3">
        <a href="#">Tienda</a>
        <a href="contacto.html">Contacto</a>
        <a href="halloween.html">Halloween</a>
        <a href="quienes-somos.html">Quiénes somos</a>
        <button id="view-cart-btn" class="btn btn-outline-primary">
          <i class="fas fa-shopping-cart"></i> (<span id="cart-count">0</span>)
        </button>
        <?php if ($usuario): ?>
          <span class="ms-3 fw-semibold text-dark">
            👤 <?= htmlspecialchars($usuario) ?>
          </span>
          <a href="logout.php" class="btn btn-sm btn-danger ms-2">Cerrar sesión</a>
        <?php else: ?>
          <a href="registro.html" class="btn btn-sm btn-success ms-3">Registro / Iniciar sesión</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>

  <!-- Hero -->
  <section class="hero">
    <h2><strong>Catálogo de Productos</strong></h2>
    <p>Te presentamos nuestras referencias más solicitadas</p>
    <p>¡Añade los detalles personalizados que más te gusten!</p>
  </section>

  <!-- Productos -->
  <div class="product-container">
    <div class="product" data-name="Amigurumi Ferxxo" data-price="65000">
      <h2>Amigurumi Ferxxo</h2>
      <img src="productos/1.jpg" alt="Amigurumi Ferxxo" />
      <p class="product-price">COP65.000</p>
      <textarea class="custom-text" placeholder="Personalización:"></textarea>
      <button class="add-to-cart">Añadir al carrito</button>
    </div>
    <div class="product" data-name="Amigurumi Stitch" data-price="70000">
      <h2>Amigurumi Stitch</h2>
      <img src="productos/2.jpg" alt="Amigurumi Stitch" />
      <p class="product-price">COP70.000</p>
      <textarea class="custom-text" placeholder="Personalización:"></textarea>
      <button class="add-to-cart">Añadir al carrito</button>
    </div>
    <div class="product" data-name="Amigurumi Halloween" data-price="80000">
      <h2>Amigurumi Halloween</h2>
      <img src="productos/3.jpg" alt="Amigurumi Halloween" />
      <p class="product-price">COP80.000</p>
      <textarea class="custom-text" placeholder="Personalización:"></textarea>
      <button class="add-to-cart">Añadir al carrito</button>
    </div>
  </div>
    <!-- Modal Carrito -->
  <div class="modal fade" id="cartModal" tabindex="-1" aria-labelledby="cartModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="cartModalLabel">Tu carrito</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Cerrar"></button>
        </div>
        <div class="modal-body" id="cart-items"></div>
        <div class="modal-footer">
          <h5>Total: <span id="cart-total">0</span> COP</h5>
          <form action="checkout.php" method="POST">
            <input type="hidden" name="cart-data" id="cart-data">
            <button type="submit" class="btn btn-primary">Confirmar compra</button>
          </form>
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cerrar</button>
        </div>
      </div>
    </div>
  </div>
  <!-- Script Carrito -->
  <script>

    let cart = [];

    function updateCartCount() {
      document.getElementById("cart-count").innerText = cart.length;
    }

    function updateCartModal() {
      const cartItemsContainer = document.getElementById("cart-items");
      const totalContainer = document.getElementById("cart-total");
      const cartDataInput = document.getElementById("cart-data");

      cartItemsContainer.innerHTML = "";
      
      cart.forEach((item, index) => {
        const div = document.createElement("div");
        div.classList.add("mb-2", "border-bottom", "pb-2");
        div.innerHTML = `
          <strong>${item.name}</strong><br>
          Precio: ${item.price} COP<br>
          Personalización: ${item.customText}<br>
          <button class="btn btn-danger btn-sm mt-2" data-index="${index}">Eliminar</button>
        `;
        cartItemsContainer.appendChild(div);
      });

      const total = cart.reduce((sum, item) => sum + item.price, 0);
      totalContainer.innerText = total;

      // Guardar el carrito en JSON para checkout.php
      cartDataInput.value = JSON.stringify(cart);

      // Botones eliminar
      document.querySelectorAll("#cart-items button").forEach(btn => {
        btn.addEventListener("click", (e) => {
          const idx = parseInt(e.target.getAttribute("data-index"));
          cart.splice(idx, 1);
          updateCartCount();
          updateCartModal();
        });
      });
    }

    // Añadir producto
    document.querySelectorAll(".add-to-cart").forEach(button => {
      button.addEventListener("click", () => {
        const product = button.closest(".product");
        const name = product.dataset.name;
        const price = parseInt(product.dataset.price);
        const customText = product.querySelector(".custom-text").value;

        cart.push({ name, price, customText });
        updateCartCount();
      });
    });

    // Abrir modal carrito
    document.getElementById("view-cart-btn").addEventListener("click", () => {
      updateCartModal();
      const cartModal = new bootstrap.Modal(document.getElementById("cartModal"));
      cartModal.show();
    });
  </script>
  <!-- Footer -->
  <footer class="footer">
    <h2>Redes Sociales</h2>
    <p>Contáctanos y síguenos en nuestras redes sociales</p>
    <div class="redes-sociales">
      <a href="https://www.instagram.com/beestich_/" target="_blank" title="Instagram">
        <i class="fab fa-instagram"></i>
      </a>
      <a href="https://wa.me/573180603217" target="_blank" title="WhatsApp">
        <i class="fab fa-whatsapp"></i>
      </a>
      <a href="https://www.tiktok.com/@beestich_" target="_blank" title="TikTok">
        <i class="fab fa-tiktok"></i>
      </a>
    </div>
  </footer>
</body>
</html>
