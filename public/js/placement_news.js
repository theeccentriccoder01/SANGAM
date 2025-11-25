function shareCard(element) {
    const cardUrl = window.location.href; // Get the current page URL
    navigator.clipboard.writeText(cardUrl).then(() => {
    try { window.SangamUI?.toast?.success('Link copied to clipboard!'); }
    catch(_) { alert('Link copied to clipboard!'); }
    }).catch(err => {
        console.error("Error copying link: ", err);
    });
}
