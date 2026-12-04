export function openEnexaBlankPopup() {
  try {
    const width = 460;
    const height = 700;
    const left = Math.max(0, Math.round((window.screen.width - width) / 2));
    const top = Math.max(0, Math.round((window.screen.height - height) / 2));
    return window.open(
      'about:blank',
      'EnexaPayPopup',
      `popup=yes,width=${width},height=${height},left=${left},top=${top},menubar=no,toolbar=no,location=no,status=no,scrollbars=yes,resizable=yes`
    );
  } catch {
    return null;
  }
}

export function navigateEnexaPopup(popupRef, checkoutUrl) {
  if (!checkoutUrl) return null;
  const url = checkoutUrl.includes('?') ? `${checkoutUrl}&mode=popup` : `${checkoutUrl}?mode=popup`;
  try {
    if (popupRef && !popupRef.closed) {
      popupRef.location.href = url;
      popupRef.focus?.();
      return popupRef;
    }
  } catch {
    // Fallback below
  }
  return window.open(url, '_blank');
}
