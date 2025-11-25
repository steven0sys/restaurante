<section id="grafos" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">  tu plato ideal</h2>
    <p class="text-center text-muted mb-4">Responde las preguntas y descubre qué plato combina contigo</p>

    <div class="card shadow-lg mx-auto p-4 text-center" style="max-width: 500px; border-radius: 1rem;">
      <h4 id="pregunta">¿Tienes hambre de algo ligero?</h4>

      <div id="botones" class="d-flex justify-content-center gap-3 mt-4">
        <button class="btn btn-warning btn-lg" onclick="responder('si')">Sí</button>
        <button class="btn btn-secondary btn-lg" onclick="responder('no')">No</button>
      </div>

      <p class="mt-4 fs-5 fw-semibold" id="resultado"></p>
      <button id="reiniciar" class="btn btn-primary mt-3" style="display:none;" onclick="reiniciar()">Volver a jugar</button>
    </div>
  </div>

  <script>
// === Grafo gastronómico ===

// Este objeto representa un GRAFO (más específicamente un ÁRBOL DE DECISIONES).
// Cada nodo tiene una "pregunta", y dos posibles caminos: "si" o "no".
// Los nodos finales no tienen más preguntas, sino un "plato" como resultado.
const grafo = {
  pregunta: "¿Tienes hambre de algo ligero?",
  si: {
    pregunta: "¿Prefieres algo frío en lugar de caliente?",
    si: {
      pregunta: "¿Te gusta lo saludable?",
      si: { plato: "Ensalada tropical — fresca, colorida y llena de energía." },
      no: { plato: "Helado artesanal — dulce y refrescante." }
    },
    no: {
      pregunta: "¿Te gustaría una sopa en lugar de una bebida?",
      si: { plato: "Sopa del día — reconfortante y deliciosa." },
      no: { plato: "Jugo natural — ideal para refrescarte." }
    }
  },
  no: {
    pregunta: "¿Te apetece algo salado en lugar de dulce?",
    si: {
      pregunta: "¿Eres amante de la carne?",
      si: {
        pregunta: "¿Prefieres algo rápido antes que algo elaborado?",
        si: { plato: "Hamburguesa de la casa — jugosa y sabrosa." },
        no: { plato: "Bistec con papas — una comida completa y potente." }
      },
      no: {
        pregunta: "¿Te gusta la comida italiana?",
        si: { plato: "Pasta carbonara — cremosa y deliciosa." },
        no: { plato: "Pizza margarita — un clásico irresistible." }
      }
    },
    no: {
      pregunta: "¿Quieres un postre antes que una bebida caliente?",
      si: {
        pregunta: "¿Prefieres algo ligero en lugar de algo muy dulce?",
        si: { plato: "Cupcake de vainilla — suave y esponjoso." },
        no: { plato: "Brownie con helado — para los amantes del chocolate." }
      },
      no: {
        pregunta: "¿Te gusta el café?",
        si: { plato: "Cappuccino — ideal para cerrar la comida con estilo." },
        no: { plato: "Té verde — relajante y natural." }
      }
    }
  }
};

// === Variable que guarda el nodo actual del grafo ===
// Al principio, el nodo actual es la raíz del grafo (la primera pregunta).
let nodoActual = grafo;


// === Función que avanza en el grafo según la respuesta del usuario ===
function responder(respuesta) {
  // Cambia el nodo actual al nodo correspondiente ("si" o "no")
  nodoActual = nodoActual[respuesta];

  // Obtiene los elementos HTML donde se muestran las preguntas y resultados
  const preguntaElem = document.getElementById("pregunta");
  const resultadoElem = document.getElementById("resultado");

  // Si el nodo actual contiene un "plato", significa que llegamos a una hoja (final)
  if (nodoActual.plato) {
    preguntaElem.textContent = "Tu plato ideal es:";
    document.getElementById("botones").style.display = "none"; // Oculta los botones
    resultadoElem.textContent = nodoActual.plato; // Muestra el resultado final
    document.getElementById("reiniciar").style.display = "inline-block"; // Muestra botón para reiniciar
  } else {
    // Si todavía hay una pregunta, actualiza el texto en pantalla
    preguntaElem.textContent = nodoActual.pregunta;
    resultadoElem.textContent = "";
    animarTransicion(); // Aplica una animación suave al cambiar de pregunta
  }
}


// === Función que reinicia el cuestionario (vuelve al inicio del grafo) ===
function reiniciar() {
  nodoActual = grafo; // Regresa al nodo raíz

  // Restaura el contenido visual a su estado inicial
  document.getElementById("pregunta").textContent = nodoActual.pregunta;
  document.getElementById("botones").style.display = "flex";
  document.getElementById("resultado").textContent = "";
  document.getElementById("reiniciar").style.display = "none";

  animarTransicion(); // Añade una pequeña animación
}


// === Función visual para animar la tarjeta al cambiar de pregunta ===
function animarTransicion() {
  // Selecciona la tarjeta principal del grafo
  const card = document.querySelector("#grafos .card");

  // Aplica una transición de escala para dar efecto de movimiento suave
  card.style.transition = "all 0.3s ease";
  card.style.transform = "scale(0.98)";

  // Regresa la tarjeta a su tamaño original después de un breve tiempo
  setTimeout(() => {
    card.style.transform = "scale(1)";
  }, 150);
}
</script>

</section>