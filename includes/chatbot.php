<div class="mainBot">
    <img src="./assets/images/logoChatbot.png" id="chatbotIMG" alt="Tico Chatbot" onclick="this.parentElement.classList.add('aberto')">

    <div class="chabotOpen">
        <div class="CabecalhoBot">
            <div>
                <h1>Tico · Assistente ZooPicoas</h1>
            </div>
            <button type="button" class="FecharBot" aria-label="Fechar chat" onclick="this.closest('.mainBot').classList.remove('aberto')">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <?php if (!isset($_SESSION["user_id"])): ?>
            <div class="BotMensagens" id="BotMensagens">
                <div class="MensagemBot">
                    Olá! Eu sou o Tico, queria poder falar contigo mas para isso acontecer tens de fazer login.
                </div>
            </div>

            <form class="FormularioBot" id="FormularioBot">
                <input type="text" name="message" id="CampoMensagem" placeholder="Escreve uma mensagem..." autocomplete="off" required value="texto bloqueado " disabled>
                <button type="submit" aria-label="Enviar" disabled>
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>

        <?php else: ?>

            <div class="BotMensagens" id="BotMensagens">
                <div class="MensagemBot">
                    Olá! Eu sou o Tico, vamos conversar? Pergunta-me sobre horários, bilhetes, preços ou animais.
                </div>
            </div>

            <form class="FormularioBot" id="FormularioBot" method="post" action="./api/bot.php"> 
                <input type="text" name="message" id="CampoMensagem" placeholder="Escreve uma mensagem..." autocomplete="off" required>
                <button type="submit" aria-label="Enviar">
                    <i class="fa-solid fa-paper-plane"></i>
                </button>
            </form>

        <?php endif; ?>
    </div>
</div>