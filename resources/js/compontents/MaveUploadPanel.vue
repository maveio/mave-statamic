<template>
  <div class="mave-statamic-upload-panel">
    <mave-upload
      :token="token"
      class="mave-statamic-upload"
      @statechange="updateState"
      @completed="$emit('completed', $event.detail.embed)"
    >
      <div slot="initial" class="mave-statamic-upload-state">
        <svg aria-hidden="true" width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"><path d="M12 16V4m-5 5 5-5 5 5M4 16v4h16v-4" /></svg>
        <strong>Drop a video or audio file here</strong>
        <button type="button" class="mave-statamic-button mave-statamic-upload-select" data-mave-upload-select>Select file</button>
        <span class="mave-statamic-upload-connecting" role="status">Connecting to Mave…</span>
      </div>

      <div slot="uploading" class="mave-statamic-upload-state">
        <strong>Uploading…</strong>
        <div class="mave-statamic-upload-progress">
          <progress :value="progress" max="100" aria-label="Upload progress"></progress>
          <span aria-hidden="true">{{ progress }}%</span>
        </div>
      </div>

      <div slot="processing" class="mave-statamic-upload-state">
        <strong role="status">Processing media…</strong>
        <div class="mave-statamic-upload-progress">
          <progress aria-label="Processing media"></progress>
        </div>
      </div>

      <div slot="error" class="mave-statamic-upload-state">
        <strong>Could not upload this file</strong>
        <p class="mave-statamic-upload-error" role="alert">{{ error }}</p>
        <button type="button" class="mave-statamic-button" data-mave-upload-select>Choose another file</button>
      </div>

      <div slot="done" class="mave-statamic-upload-state">
        <strong role="status">Upload complete</strong>
      </div>
    </mave-upload>
  </div>
</template>

<script>
export default {
  props: {
    token: { type: String, required: true },
  },

  emits: ['completed'],

  data() {
    return {
      error: '',
      progress: 0,
    };
  },

  methods: {
    updateState({ detail }) {
      this.error = detail.error?.message ?? '';
      this.progress = detail.progress;
    },
  },
};
</script>
