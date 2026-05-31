
let modal, imgModal, legenda;


function contadorVisitas() {
    const campoContagem = document.getElementById('contagem');
    if (!campoContagem) return;

    let visitas = localStorage.getItem('contagem_visitas') || 0;
    visitas = parseInt(visitas) + 1;
    localStorage.setItem('contagem_visitas', visitas);
    campoContagem.innerText = visitas;
}


window.onload = function() {
   
    contadorVisitas();


    modal = document.getElementById('modal');
    imgModal = document.getElementById('img-ampliada');
    legenda = document.getElementById('legenda-modal');


   const elementos = document.querySelectorAll('a, button, .foto-clicavel, .link-rodape, .link-atracoes');
    elementos.forEach(el => {
        el.onmouseenter = () => el.classList.add('js-destaque-ativo');
        el.onmouseleave = () => el.classList.remove('js-destaque-ativo');
    });

    
    const todasFotos = document.querySelectorAll('.foto-clicavel');
    todasFotos.forEach(foto => {
        foto.onclick = function() {
            
            let caminho = this.getAttribute('data-src');
            const texto = this.getAttribute('data-legenda') || "Bragança";

            if (!caminho) {
                const bg = getComputedStyle(this).backgroundImage;
                caminho = bg.replace(/^url\(["']?/, '').replace(/["']?\)$/, '');
            }

            if (caminho && caminho !== 'none') {
                abrirModal(caminho, texto);
            }
        };
    });
};

function abrirModal(src, texto) {
    if (modal && imgModal) {
        modal.style.display = "flex";
        imgModal.src = src;
        legenda.innerText = texto;
    }
}

function fecharModal() {
    if (modal) {
        modal.style.display = "none";
    }
}

document.addEventListener('keydown', (event) => {
    if (event.key === "Escape") fecharModal();
});
