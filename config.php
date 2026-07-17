<?php
define("DATA_DIR", __DIR__ . "/data/");
define("SERVER", "http://czrat.liveblog365.com/");

define("TELEGRAM_BOT_TOKEN", "8327751035:AAGkbJ1iZsl4CCNVgtCZU5xnIrpp2a-lqIY");
define("PARENT_CHAT_ID", "-1004360782601");
define("API", "https://tel-api.agaalex0011.workers.dev/bot" . TELEGRAM_BOT_TOKEN . "/");
define("IDBOT", "@Hasanbaba_ramot_bot");

// دست نزنید
define("OFFLINE_TIMEOUT", 15);
define("DEVELOPER", "CZ_Rat_News\nPower by:\n > @CactusBlack_Chanel\n > @SGCG_Chanel");
define("HOW_ME", "t.me/CZ_Rat_News/4");
if (!file_exists(DATA_DIR)) {mkdir(DATA_DIR, 0755, true);}