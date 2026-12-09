initSW();
function initSW() {
    if (!("serviceWorker" in navigator)) {
        // Service worker isn't supported
        return;
    }

    if (!("PushManager" in window)) {
        // Push isn't supported
        return;
    }

    // Register the service worker
    navigator.serviceWorker
        .register("../serviceworker.js")
        .then(() => {
            initPush();
        })
        .catch((err) => {
            console.log(err);
        });
}

function initPush() {
    if (!navigator.serviceWorker.ready) {
        return;
    }
    const storage = localStorage.getItem("vuex");
    // console.log(JSON.parse(storage))
    if(JSON.parse(storage)?.token.length > 0) {
        console.log('turi token');
        new Promise(function (resolve, reject) {
            const permissionResult = Notification.requestPermission(function (result) {
                resolve(result);
            });

            if (permissionResult) {
                permissionResult.then(resolve, reject);
            }
        })
            .then((permissionResult) => {
                if (permissionResult !== "granted") {
                    throw new Error("We weren't granted permission.");
                }
                subscribeUser();
            });
    }
}

function subscribeUser() {
    navigator.serviceWorker.ready
        .then((registration) => {
            const subscribeOptions = {
                userVisibleOnly: true,
                applicationServerKey: urlBase64ToUint8Array(
                    "BF67srwwERJGrQEOhnrsrm11OhhulgZlgZGx5YupDbR2s5uCn4RiaIY8xGfJFAy5D2ilWJI3DvHwEyiSJWkKsHM"
                    //"BEcaJq5Sm_in_f1-Oy4dww3akd5GnNIDmFLrppYOwHBMMher7QhH1ovcKEqDLTflL3Xd7MkYwLvxQdmJEnVYHAc"
                ),
            };

            return registration.pushManager.subscribe(subscribeOptions);
        })
        .then((pushSubscription) => {
            storePushSubscription(pushSubscription);
        });
}

function urlBase64ToUint8Array(base64String) {
    let padding = '='.repeat((4 - base64String.length % 4) % 4);
    let base64 = (base64String + padding)
        .replace(/\-/g, '+')
        .replace(/_/g, '/');

    let rawData = window.atob(base64);
    let outputArray = new Uint8Array(rawData.length);

    for (let i = 0; i < rawData.length; ++i) {
        outputArray[i] = rawData.charCodeAt(i);
    }
    return outputArray;
}

function storePushSubscription(pushSubscription) {
    const storage = localStorage.getItem("vuex");
    let token = JSON.parse(storage).token;

    fetch("/api/push", {
        method: "POST",
        body: JSON.stringify(pushSubscription),
        headers: {
            Accept: "application/json",
            "Content-Type": "application/json",
            Authorization: "Bearer " + token,
        },
    })
        .then((res) => res.json())
        .then((res) => {
            console.log(res);
        })
        .catch((err) => {
            console.log(err);
        });
}
