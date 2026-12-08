<template>
  <div class="mave-statamic-field">
    <div v-if="value && (!inlinePicker || !pickerIsOpen)" class="mave-relative">
      <mave-player
        :embed="value"
        :theme="theme"
        class="mave-w-full mave-aspect-video mave-rounded-md mave-overflow-hidden"
      ></mave-player>
      <div class="mave-statamic-player-actions">
        <button type="button" class="mave-statamic-button" :disabled="!token" @click="openPicker">Change video</button>
        <button type="button" class="mave-statamic-button" @click="removeVideo">Remove video</button>
      </div>
    </div>

    <button v-else-if="!pickerIsOpen && token" type="button" class="mave-statamic-button" @click="openPicker">Choose video</button>
    <p v-if="!token" class="mave-mt-2">Configure the Mave API key and library ID to browse videos.</p>
    <p v-if="componentsError" role="alert" class="mave-mt-2">Could not load Mave video components.</p>

    <component
      :is="inlinePicker ? 'section' : 'dialog'"
      v-if="token && (!inlinePicker || pickerIsOpen)"
      ref="picker"
      :class="inlinePicker ? 'mave-statamic-picker-inline' : 'mave-statamic-picker'"
      :aria-label="inlinePicker ? 'Mave video library' : 'Choose Mave video'"
      @close="closePicker"
    >
      <div v-if="pickerIsOpen" class="mave-flex mave-flex-col mave-h-full">
        <header class="mave-statamic-picker-header">
          <strong>{{ uploadIsActive ? 'Upload video' : 'Mave video library' }}</strong>
          <div class="mave-flex mave-flex-wrap mave-gap-2">
            <button v-if="upload && !uploadIsActive" type="button" class="mave-statamic-button" @click="uploadIsActive = true">Upload video</button>
            <button v-if="uploadIsActive" type="button" class="mave-statamic-button" @click="uploadIsActive = false">Back to library</button>
            <button v-if="inlinePicker && value" type="button" class="mave-statamic-button" @click="closePicker">Cancel</button>
            <button v-if="!inlinePicker" type="button" class="mave-statamic-button" aria-label="Close video picker" @click="closePicker">×</button>
          </div>
        </header>

        <div class="mave-statamic-picker-content" :class="{ 'mave-statamic-picker-library': !uploadIsActive }">
          <MaveLibrary
            v-show="!uploadIsActive"
            :endpoint="meta.maveApiEndpoint"
            :cdn-endpoint="meta.maveCdnEndpoint"
            :token="token"
            @select="selectVideo"
          />

          <MaveUploadPanel
            v-if="uploadIsActive"
            :token="token"
            @completed="selectVideo"
          />
        </div>
      </div>
    </component>
  </div>
</template>

<script>
import FieldtypeMixin from 'mave-statamic-fieldtype';
import MaveLibrary from './MaveLibrary.vue';
import MaveUploadPanel from './MaveUploadPanel.vue';

export default {
  mixins: [FieldtypeMixin],
  components: { MaveLibrary, MaveUploadPanel },

  data() {
    return {
      pickerIsOpen: this.config?.inline_picker === true && !this.value && Boolean(this.meta.maveApi),
      uploadIsActive: false,
      componentsError: false,
      token: this.meta.maveApi,
      theme: this.meta.maveTheme,
      upload: this.meta.maveUpload,
    };
  },

  computed: {
    inlinePicker() {
      return this.config?.inline_picker === true;
    },
  },

  mounted() {
    import(/* @vite-ignore */ this.meta.maveComponentsSrc).catch(() => {
      this.componentsError = true;
    });
  },

  methods: {
    selectVideo(embed) {
      if (this.pickerIsOpen && embed) {
        this.update(embed);
        this.closePicker();
      }
    },
    removeVideo() {
      this.update(null);
      if (this.inlinePicker) this.openPicker();
    },
    openPicker() {
      if (!this.token) return;

      this.pickerIsOpen = true;
      if (this.inlinePicker) return;

      this.$nextTick(() => {
        const picker = this.$refs.picker;
        if (this.pickerIsOpen && picker && !picker.open) {
          picker.showModal();
        }
      });
    },
    closePicker() {
      this.pickerIsOpen = false;
      this.uploadIsActive = false;
      const picker = this.$refs.picker;
      if (picker?.open) picker.close();
    },
  },
};
</script>
