var clientID = "chatid" // chat id raqami

var TelegramBotToken = "token"; // bot tokeni

var TelegramBotAPI = "https://api.telegram.org/bot" + TelegramBotToken + "/";

function searchUnreadEmail() {
    for (var loop3times = 0; loop3times <= 3; loop3times++) {

        var threads = GmailApp.search('is:unread subject:{Education_Coders：}');

        for (var i = threads.length - 1; i >= 0; i--) {
            var message = threads[i].getMessages();
            Logger.log(message[0].getSubject() + '\n' + message[0].getPlainBody());
            cleansingData = message[0].getPlainBody();

            if (message[0].getSubject() == "Education_Coders：") {
                var outputString = splitter(cleansingData, 4096);
            }

            for (var j = 0; j < outputString.length; ++j) {
                var lastPage = outputString.length - 1
                var strLastPage = lastPage.toString()
                if (j === 0) {
                    Content = '●(' + 0 + '/' + strLastPage + ")" + outputString[j];
                } else {
                    Content = '◉(' + j.toString() + '/' + strLastPage + ')' + outputString[j];
                }

                pushTelegramBotMessage(Content);

                if (j === 0) {
                    threads[i].markRead();
                }
            }
        }
        Utilities.sleep(15000);
    }
}

function splitter(str, l) {
    var strs = [];
    while (str.length > l) {
        var pos = str.substring(0, l).lastIndexOf(' ');
        pos = pos <= 0 ? l : pos;
        strs.push(str.substring(0, pos));
        var i = str.indexOf(' ', pos) + 1;
        if (i < pos || i > pos + l)
            i = pos;
        str = str.substring(i);
    }
    strs.push(str);
    return strs;
}

function pushTelegramBotMessage(message) {
    var payload = {
        "method": "sendMessage",
        "chat_id": clientID,
        "text": message,
    }
    var options = {
        "method": "post",
        "contentType": "application/json",
        "payload": JSON.stringify(payload)
    };
    UrlFetchApp.fetch(TelegramBotAPI + "sendMessage", options);
}