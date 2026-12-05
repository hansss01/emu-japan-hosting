/**
 * Ubah pesan modal ajakan login secara dinamis berdasarkan aksi yang ditekan
 */
function setLoginPromptMessage(customMessage) {
    const msgElem = document.getElementById('loginPromptMessage');
    if (msgElem && customMessage) {
        msgElem.textContent = customMessage;
    }
}