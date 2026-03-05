async function registerPush(vapidPublicKey) {

    if (!('serviceWorker' in navigator)) {
        console.log('SW not supported');
        alert('Уведомления не поддерживаются');
        return;
    }

    const registration = await navigator.serviceWorker.register('/sw.js');

    const permission = await Notification.requestPermission();
    if (permission !== 'granted') {
        alert('Разрешите уведомления');
        return;
    }

    const sw = await navigator.serviceWorker.ready;
    let subscriptionAlready = await sw.pushManager.getSubscription();
    if(subscriptionAlready){
        console.log('Подписка на уведомления уже есть, она будет обновлена');
    }

    const subscription = await registration.pushManager.subscribe({
        userVisibleOnly: true,
        applicationServerKey: urlBase64ToUint8Array(vapidPublicKey)
    });
    
    console.log('subscription=', subscription);

    const response = await fetch('/api-save-subscription', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(subscription)
    });

    const text = await response.text();
    console.log("Server response:", text);    
    console.log('Push registered');
}


function urlBase64ToUint8Array(base64String) {
    const padding = '='.repeat((4 - base64String.length % 4) % 4);
    const base64 = (base64String + padding)
        .replace(/-/g, '+')
        .replace(/_/g, '/');
    const rawData = atob(base64);
    return Uint8Array.from([...rawData].map(char => char.charCodeAt(0)));
}