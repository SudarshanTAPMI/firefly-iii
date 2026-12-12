<link href="v1/css/toast-v2.css?v={{ $FF_VERSION }}" rel="stylesheet">
<div class="ff-v2-toasts" aria-live="polite">
    <template x-if="notifications.success.show">
        <div class="ff-v2-toast" role="status"
             x-data="{ timer: null, hovered: false, focused: false, init() { this.startTimer() }, startTimer() { clearTimeout(this.timer); if (!this.hovered && !this.focused) this.timer = setTimeout(() => notifications.success.show = false, 3000) }, pauseTimer() { clearTimeout(this.timer) }, destroy() { clearTimeout(this.timer) } }"
             @success-toast-refresh.window="startTimer()"
             @mouseenter="hovered = true; pauseTimer()" @mouseleave="hovered = false; startTimer()"
             @focusin="focused = true; pauseTimer()" @focusout="if (!$el.contains($event.relatedTarget)) { focused = false; startTimer() }">
            <span class="material-icons-outlined ff-v2-toast__icon ff-v2-toast__icon--success" aria-hidden="true">check</span>
            <div class="ff-v2-toast__body">
                <strong>{{ __('firefly.flash_success') }}</strong>
                <template x-if="notifications.success.url != ''"><a :href="notifications.success.url" x-text="notifications.success.text"></a></template>
                <template x-if="notifications.success.url == ''"><span x-text="notifications.success.text"></span></template>
            </div>
            <button type="button" class="ff-v2-toast__close" @click="notifications.success.show = false" aria-label="{{ __('firefly.close') }}">&times;</button>
        </div>
    </template>
    <template x-if="notifications.error.show">
        <div class="ff-v2-toast" role="alert">
            <span class="material-icons-outlined ff-v2-toast__icon ff-v2-toast__icon--error" aria-hidden="true">close</span>
            <div class="ff-v2-toast__body">
                <strong>{{ __('firefly.flash_error') }}</strong>
                <template x-if="notifications.error.url != ''"><a :href="notifications.error.url" x-text="notifications.error.text"></a></template>
                <template x-if="notifications.error.url == ''"><span x-text="notifications.error.text"></span></template>
            </div>
            <button type="button" class="ff-v2-toast__close" @click="notifications.error.show = false" aria-label="{{ __('firefly.close') }}">&times;</button>
        </div>
    </template>
    <template x-if="notifications.wait.show">
        <div class="ff-v2-toast" role="status">
            <span class="material-icons-outlined ff-v2-toast__icon ff-v2-toast__icon--info spin" aria-hidden="true">autorenew</span>
            <div class="ff-v2-toast__body"><span x-text="notifications.wait.text"></span></div>
            <button type="button" class="ff-v2-toast__close" @click="notifications.wait.show = false" aria-label="{{ __('firefly.close') }}">&times;</button>
        </div>
    </template>
</div>
