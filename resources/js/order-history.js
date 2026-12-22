// Histórico de pedidos do cliente, salvo no navegador (sem precisar de login)

function orderHistoryKey(storeSlug) {
    return `pedidos_${storeSlug}`;
}

function saveOrderToHistory(storeSlug, order) {
    const key = orderHistoryKey(storeSlug);
    let history = [];

    try {
        history = JSON.parse(localStorage.getItem(key)) || [];
    } catch (e) {
        history = [];
    }

    // Evita duplicar o mesmo pedido
    history = history.filter(o => o.id !== order.id);

    history.unshift(order); // mais recente primeiro

    // Mantém só os últimos 10 pedidos
    history = history.slice(0, 10);

    localStorage.setItem(key, JSON.stringify(history));
}

function getOrderHistory(storeSlug) {
    const key = orderHistoryKey(storeSlug);
    try {
        return JSON.parse(localStorage.getItem(key)) || [];
    } catch (e) {
        return [];
    }
}

window.saveOrderToHistory = saveOrderToHistory;
window.getOrderHistory = getOrderHistory;