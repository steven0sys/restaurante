<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Adivina tu plato ideal 🍽️</title>
<style>
  body {
    background: linear-gradient(135deg, #ffe8d6, #ffb4a2);
    font-family: 'Poppins', sans-serif;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 100vh;
    color: #333;
    text-align: center;
    overflow: hidden;
  }

  .card {
    background: white;
    padding: 35px;
    border-radius: 20px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.2);
    width: 400px;
    transition: all 0.5s ease;
    animation: fadeIn 0.6s;
  }

  h2 {
    font-size: 1.4em;
    margin-bottom: 25px;
  }

  button {
    background-color: #ff7b00;
    border: none;
    color: white;
    padding: 12px 25px;
    margin: 10px;
    border-radius: 10px;
    font-size: 1em;
    cursor: pointer;
    transition: 0.3s;
  }

  button:hover {
    background-color: #ff5100;
    transform: scale(1.05);
  }

  .resultado {
    font-size: 1.4em;
    font-weight: bold;
    margin-top: 15px;
  }

  #reiniciar {
    display: none;
    background-color: #0077b6;
  }

  #reiniciar:hover {
    background-color: #005f8a;
  }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(15px); }
    to { opacity: 1; transform: translateY(0); }
  }
</style>
</head>
<body>

<div class="card">
  <h2 id="pregunta">¿Tienes hambre de algo ligero?</h2>
  <div id="botones">
    <button onclick="responder('si')">Sí</button>
    <button onclick="responder('no')">No</button>
  </div>
  <p class="resultado" id="resultado"></p>
  <button id="reiniciar" onclick="reiniciar()">🔁 Volver a jugar</button>
</div>

<script>
// Grafo extendido de decisiones gastronómicas
const grafo = {
  pregunta: "¿Tienes hambre de algo ligero?",
  si: {
    pregunta: "¿Prefieres algo frío o caliente?",
    si: {
      pregunta: "¿Te gusta lo saludable?",
      si: { plato: "Ensalada tropical — fresca, colorida y llena de energía." },
      no: { plato: "Helado artesanal — dulce y refrescante." }
    },
    no: {
      pregunta: "¿Te gustaría una sopa o una bebida?",
      si: { plato: "Sopa del día — reconfortante y deliciosa." },
      no: { plato: "Jugo natural — ideal para refrescarte." }
    }
  },
  no: {
    pregunta: "¿Te apetece algo salado o dulce?",
    si: {
      pregunta: "¿Eres amante de la carne?",
      si: {
        pregunta: "¿Prefieres algo rápido o elaborado?",
        si: { plato: "🍔 Hamburguesa de la casa — jugosa y sabrosa." },
        no: { plato: "🥩 Bistec con papas — una comida completa y potente." }
      },
      no: {
        pregunta: "¿Te gusta la comida italiana?",
        si: { plato: "🍝 Pasta carbonara — cremosa y deliciosa." },
        no: { plato: "🍕 Pizza margarita — un clásico irresistible." }
      }
    },
    no: {
      pregunta: "¿Quieres un postre o una bebida caliente?",
      si: {
        pregunta: "¿Prefieres algo ligero o muy dulce?",
        si: { plato: "🧁 Cupcake de vainilla — suave y esponjoso." },
        no: { plato: "🍫 Brownie con helado — para los amantes del chocolate." }
      },
      no: {
        pregunta: "¿Te gusta el café?",
        si: { plato: "☕ Cappuccino — ideal para cerrar la comida con estilo." },
        no: { plato: "🍵 Té verde — relajante y natural." }
      }
    }
  }
};

let nodoActual = grafo;

function responder(respuesta) {
  nodoActual = nodoActual[respuesta];

  if (nodoActual.plato) {
    mostrarResultado(nodoActual.plato);
  } else {
    document.getElementById("pregunta").textContent = nodoActual.pregunta;
    animarPregunta();
  }
}

function mostrarResultado(texto) {
  document.getElementById("pregunta").textContent = "Tu plato ideal es:";
  document.getElementById("botones").style.display = "none";
  document.getElementById("resultado").textContent = texto;
  document.getElementById("reiniciar").style.display = "inline-block";
}

function reiniciar() {
  nodoActual = grafo;
  document.getElementById("pregunta").textContent = nodoActual.pregunta;
  document.getElementById("botones").style.display = "block";
  document.getElementById("resultado").textContent = "";
  document.getElementById("reiniciar").style.display = "none";
  animarPregunta();
}

function animarPregunta() {
  const card = document.querySelector('.card');
  card.style.animation = "none";
  void card.offsetWidth; // Reinicia animación
  card.style.animation = "fadeIn 0.6s";
}
</script>

</body>
</html>
