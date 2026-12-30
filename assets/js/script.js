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

const mainBot = document.querySelector('.mainBot');
const chatbotIMG = document.getElementById('chatbotIMG');
const FecharBot = document.querySelector('.FecharBot');

if (mainBot && chatbotIMG && FecharBot) {
    chatbotIMG.addEventListener('click', () => {
        mainBot.classList.add('aberto');
    });

    FecharBot.addEventListener('click', () => {
        mainBot.classList.remove('aberto');
    });
}

const url = 'http://localhost/PHP/ZooPicoas-PHPProjeto/api/bot.php';
const FormularioBot = document.getElementById('FormularioBot');
const BotMensagens = document.getElementById('BotMensagens');
const CampoMensagem = document.getElementById('CampoMensagem');

function MostrarMensagens(mensagemUtilizador, mensagemBot) {
    const BalaoUtilizador = document.createElement('div');
    BalaoUtilizador.className = 'MensagemUtilizador';
    BalaoUtilizador.textContent = mensagemUtilizador;
    BotMensagens.appendChild(BalaoUtilizador);

    const BalaoBot = document.createElement('div');
    BalaoBot.className = 'MensagemBot';
    BalaoBot.innerHTML = mensagemBot.replace(/\n/g, '<br>');
    BotMensagens.appendChild(BalaoBot);

    CampoMensagem.value = '';
    BotMensagens.scrollTop = BotMensagens.scrollHeight;
}

if (FormularioBot && BotMensagens && CampoMensagem) {
    FormularioBot.addEventListener('submit', async (evento) => {
        evento.preventDefault();

        const MensagemUtilizador = CampoMensagem.value.trim();
        if (!MensagemUtilizador) return;

        try {
            const res = await fetch(url, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: MensagemUtilizador }),
            });

            if (!res.ok) {
                throw new Error(`Response status: ${res.status}`);
            }

            const data = await res.json();
            MostrarMensagens(MensagemUtilizador, data.reply ?? 'Sem resposta.');
        } catch (error) {
            console.error(error.message);
            MostrarMensagens(MensagemUtilizador, 'Erro ao contactar o bot.');
        }
    });
}