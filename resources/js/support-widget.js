export function supportWidget(topics, initialPanel = '') {
    return {
        panel: initialPanel,
        topics,
        question: '',
        messages: [],
        toggle(panel) {
            this.panel = this.panel === panel ? '' : panel;
        },
        ask(question) {
            const text = question.trim();
            if (!text) return;
            const normalized = text.toLowerCase();
            const topic = this.topics.find(({ keywords }) => keywords.some((word) => normalized.includes(word)));
            this.messages.push({ question: text, answer: topic?.answer ?? 'I can help with mentors, subjects, fees, demos and joining iDelta. For anything else, please use Contact support.', url: topic?.url, label: topic?.label });
            this.question = '';
            this.$nextTick(() => { if (this.$refs.conversation) this.$refs.conversation.scrollTop = this.$refs.conversation.scrollHeight; });
        },
    };
}
