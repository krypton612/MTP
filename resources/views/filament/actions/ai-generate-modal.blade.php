<style>
    .ai-cursor { display: inline-block; width: 2px; height: 1em; background: var(--warning-400, #fb923c); animation: ai-blink 0.8s step-end infinite; vertical-align: text-bottom; margin-left: 1px; }
    @keyframes ai-blink { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    .ai-preview-box { background: var(--gray-50, #f9fafb); border: 1px solid var(--gray-200, #e5e7eb); border-radius: 0.5rem; padding: 0.75rem 1rem; min-height: 5rem; max-height: 16rem; overflow-y: auto; }
    @media (prefers-color-scheme: dark) {
        .ai-preview-box { background: var(--gray-800, #1f2937); border-color: var(--gray-700, #374151); }
    }
    .ai-gap { display: flex; flex-direction: column; gap: 1rem; }
    .ai-row { display: flex; flex-wrap: wrap; align-items: center; gap: 0.5rem; }
    .ai-note { font-size: 0.75rem; color: var(--gray-400, #9ca3af); }
    .ai-preview-text { font-size: 0.875rem; white-space: pre-wrap; word-break: break-word; line-height: 1.6; color: var(--gray-800, #1f2937); }
    .dark .ai-preview-text { color: var(--gray-200, #e5e7eb); }
</style>

<div
    x-data="{
        prompt: @js($defaultPrompt ?? ''),
        content: '',
        loading: false,
        done: false,
        applied: false,
        errorMsg: null,

        async generate() {
            if (!this.prompt.trim()) return;
            this.content = '';
            this.loading = true;
            this.done = false;
            this.applied = false;
            this.errorMsg = null;

            try {
                const response = await fetch(@js(route('ai.generate')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]')?.content ?? '',
                    },
                    body: JSON.stringify({ prompt: this.prompt }),
                });

                const reader = response.body.getReader();
                const decoder = new TextDecoder();

                while (true) {
                    const { done, value } = await reader.read();
                    if (done) break;

                    const text = decoder.decode(value, { stream: true });
                    const lines = text.split('\n');

                    for (const line of lines) {
                        if (!line.startsWith('data: ')) continue;
                        const raw = line.slice(6).trim();
                        if (raw === '[DONE]') { this.done = true; this.loading = false; continue; }
                        try {
                            const parsed = JSON.parse(raw);
                            if (parsed.error) {
                                this.errorMsg = parsed.message ?? 'Error desconocido al generar.';
                                this.loading = false;
                                this.sendNotification('danger', 'Error al generar con IA', this.errorMsg);
                                return;
                            }
                            if (parsed.content) this.content += parsed.content;
                        } catch (e) {}
                    }
                }

                this.done = true;
                this.loading = false;
            } catch (networkError) {
                this.errorMsg = 'Error de conexión. Verifica tu red e inténtalo de nuevo.';
                this.loading = false;
                this.sendNotification('danger', 'Error de conexión', this.errorMsg);
            }
        },

        apply() {
            $wire.set(@js('data.' . $fieldName), this.content);
            this.applied = true;
            this.sendNotification('success', 'Contenido generado', 'El texto fue insertado en el campo.');
        },

        sendNotification(status, title, body) {
            try { new window.FilamentNotification().title(title).body(body)[status]().send(); } catch(e) {}
        },
    }"
    class="ai-gap"
>
    {{-- Prompt label --}}
    <div>
        <label class="fi-fo-field-label">
            <span class="fi-fo-field-label-content">Describe qué debe generar la IA</span>
        </label>
    </div>

    {{-- Textarea --}}
    <x-filament::input.wrapper>
        <textarea
            x-model="prompt"
            rows="3"
            placeholder="{{ $placeholder ?? 'Ej: Descripción breve para este campo...' }}"
            class="fi-input block w-full resize-none"
            style="padding: 0.5rem 0.75rem;"
        ></textarea>
    </x-filament::input.wrapper>

    {{-- Generate button --}}
    <div>
        <x-filament::button
            color="warning"
            icon="heroicon-m-sparkles"
            x-on:click="generate()"
            x-bind:disabled="loading || !prompt.trim()"
        >
            <span x-show="!loading">✨ Generar</span>
            <span x-show="loading">Generando...</span>
        </x-filament::button>
    </div>

    {{-- Error --}}
    <div x-show="errorMsg" x-cloak x-transition>
        <x-filament::callout
            color="danger"
            icon="heroicon-o-exclamation-circle"
            heading="Error al generar"
        >
            <x-slot name="footer">
                <span x-text="errorMsg" style="font-size: 0.875rem;"></span>
            </x-slot>
        </x-filament::callout>
    </div>

    {{-- Preview --}}
    <div x-show="content" x-cloak x-transition class="ai-gap">

        <label class="fi-fo-field-label">
            <span class="fi-fo-field-label-content">Vista previa</span>
        </label>

        <div class="ai-preview-box">
            <span class="ai-preview-text" x-text="content"></span>
            <span class="ai-cursor" x-show="loading"></span>
        </div>

        <div class="ai-row">
            {{-- Apply --}}
            <div x-show="done && !applied">
                <x-filament::button
                    color="success"
                    icon="heroicon-m-check"
                    x-on:click="apply()"
                >
                    Insertar en campo
                </x-filament::button>
            </div>

            {{-- Applied confirmation --}}
            <div x-show="applied" x-cloak>
                <x-filament::callout
                    color="success"
                    icon="heroicon-o-check-circle"
                    heading="Texto insertado"
                    description="Puedes cerrar esta ventana."
                />
            </div>

            {{-- Regenerate --}}
            <div x-show="done">
                <x-filament::link
                    color="gray"
                    x-on:click="content = ''; done = false; applied = false;"
                    tag="button"
                    type="button"
                >
                    Regenerar
                </x-filament::link>
            </div>
        </div>
    </div>

    {{-- Footer note --}}
    <p class="ai-note">Límite: una generación cada 30 segundos. El contenido puede requerir revisión.</p>
</div>
