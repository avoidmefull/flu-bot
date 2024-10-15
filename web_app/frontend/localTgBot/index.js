require("dotenv").config();
const TelegramBot = require("node-telegram-bot-api");

const TG_TOKEN = process.env.TG_TOKEN;
const WEB_APP_URL = process.env.WEB_APP_URL;

const bot = new TelegramBot(TG_TOKEN, { polling: true });

bot.on("message", async (msg) => {
  const chatId = msg.chat.id;
  const text = msg.text;

  if (text === "/start") {
    await bot.sendMessage(chatId, "Launch test fronted miniApp", {
      reply_markup: {
        inline_keyboard: [
          [
            {
              text: "Launch test fronted miniApp",
              web_app: { url: WEB_APP_URL },
            },
          ],
        ],
      },
    });
  }
});
