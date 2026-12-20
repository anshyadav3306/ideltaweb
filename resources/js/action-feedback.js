export function initActionFeedback() {
    const progress = document.createElement('div');
    progress.className = 'action-progress';
    progress.hidden = true;
    progress.setAttribute('role', 'status');
    progress.setAttribute('aria-live', 'polite');

    const bar = document.createElement('span');
    bar.className = 'action-progress-bar';
    const label = document.createElement('span');
    label.className = 'action-progress-label';
    progress.append(bar, label);
    document.body.append(progress);

    let timer;
    function reset() {
        clearTimeout(timer);
        progress.hidden = true;
    }

    window.addEventListener('submit', (event) => {
        if (event.defaultPrevented || !(event.target instanceof HTMLFormElement)) return;
        if (event.target.target && event.target.target !== '_self') return;
        const method = (event.submitter?.hasAttribute('formmethod') ? event.submitter.formMethod : event.target.method || 'get').toLowerCase();
        if (method === 'dialog') return;
        label.textContent = method === 'get' ? 'Loading…' : 'Submitting…';
        progress.hidden = false;
        clearTimeout(timer);
        // Restore the page if a submission opens a download or navigation is interrupted.
        timer = setTimeout(reset, 15000);
    });
    window.addEventListener('pageshow', reset);
}
