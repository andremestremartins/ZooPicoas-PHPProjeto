
const header = document.getElementById('header');
const logo = document.querySelector('.logo-container img');
const PesquiseHeader = document.querySelector('.pesquiseMode');

window.addEventListener('scroll', () => {
    const isScrolled = window.scrollY > 50;

    header.classList.toggle('scrolled', isScrolled);

    logo.src = isScrolled
        ? './assets/images/logos/logoLaranja.png'
        : './assets/images/logos/logoBranco.png';
});

function PesquiseMode(bool) {
    header.classList.toggle('none', bool);
    PesquiseHeader.classList.toggle('none', !bool);
    
}

const FormularioBot = document.getElementById('FormularioBot');
const BotMensagens = document.getElementById('BotMensagens');
const CampoMensagemBot = document.getElementById('CampoMensagemBot');


if (FormularioBot && BotMensagens && CampoMensagemBot) {
    FormularioBot.addEventListener('submit', (evento) => {
        evento.preventDefault();
        const Texto = CampoMensagemBot.value.trim();
        if (!Texto) return;

        const BalaoUtilizador = document.createElement('div');
        BalaoUtilizador.className = 'MensagemUtilizador';
        BalaoUtilizador.textContent = Texto;
        BotMensagens.appendChild(BalaoUtilizador);

        const BalaoBot = document.createElement('div');
        BalaoBot.className = 'MensagemBot';
        BalaoBot.textContent =  null;
        BotMensagens.appendChild(BalaoBot);

        CampoMensagemBot.value = '';
        BotMensagens.scrollTop = BotMensagens.scrollHeight;
    });
}
