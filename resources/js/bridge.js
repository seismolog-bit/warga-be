// resources/js/bridge.js

window.NativeBridge = {
    // Fungsi untuk mengirim data ke Flutter
    sendMessage: function(action, data) {
        if (window.PrintChannel) {
            window.PrintChannel.postMessage(JSON.stringify({
                action: action,
                data: data
            }));
        } else {
            console.warn("Native Bridge tidak tersedia.");
        }
    },

    // Contoh fungsi cetak
    printReceipt: function(jsonData) {
        this.sendMessage('print', jsonData);
    }
};
