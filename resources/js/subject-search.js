export function subjectSearch(url, initial) {
    return {
        query: initial,
        suggestions: [],
        active: -1,
        open: false,
        requestId: 0,
        async suggest() {
            const id = ++this.requestId;
            this.active = -1;
            if (!this.query.trim()) {
                this.suggestions = [];
                this.open = false;
                return;
            }
            const params = new URLSearchParams(new FormData(this.$el.closest('form')));
            try {
                const response = await fetch(url + '?' + params.toString(), { headers: { Accept: 'application/json' } });
                if (!response.ok) throw new Error('Suggestions unavailable');
                const results = await response.json();
                if (id !== this.requestId) return;
                this.suggestions = results;
                this.open = results.length > 0;
            } catch {
                if (id === this.requestId) {
                    this.suggestions = [];
                    this.open = false;
                }
            }
        },
        move(direction) {
            if (!this.suggestions.length) return;
            this.open = true;
            this.active = this.active < 0
                ? (direction > 0 ? 0 : this.suggestions.length - 1)
                : (this.active + direction + this.suggestions.length) % this.suggestions.length;
        },
        choose(value) {
            this.query = value;
            this.open = false;
            this.$nextTick(() => this.$el.closest('form').requestSubmit());
        },
        enter(event) {
            if (this.open && this.active >= 0) {
                event.preventDefault();
                this.choose(this.suggestions[this.active]);
            }
        },
    };
}
