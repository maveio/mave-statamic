<template>
  <div class="mave-statamic-library">
    <div ref="results" class="mave-statamic-library-results" :aria-busy="loading">
      <div v-if="failedPage" class="mave-statamic-library-error" role="alert">
        <p>Could not load videos.</p>
        <button type="button" class="mave-statamic-button" @click="loadPage(failedPage.page, failedPage.trail)">Try again</button>
      </div>
      <p v-else-if="!loading && !items.length && !trail.length" class="mave-statamic-empty">This library is empty.</p>

      <div class="mave-statamic-grid">
        <template v-if="loading">
          <div v-for="index in 12" :key="index" class="mave-statamic-placeholder" aria-hidden="true"></div>
        </template>
        <template v-else>
          <button v-if="trail.length" type="button" class="mave-statamic-navigation-button" @click="loadPage(1, trail.slice(0, -1))">
            <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M20 12H4m7-7-7 7 7 7" /></svg>
            Back
          </button>
          <button
            v-for="item in items"
            :key="item.id"
            type="button"
            :class="item.folder ? 'mave-statamic-navigation-button' : 'mave-statamic-video-card'"
            :title="item.name"
            @click="item.folder ? loadPage(1, [...trail, item]) : $emit('select', item.id)"
          >
            <template v-if="item.folder">
              <svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><path d="M3 6h7l2 2h9v12H3z" /></svg>
              <span class="mave-statamic-folder-title">{{ item.name }}</span>
              <span v-if="typeof item.count === 'number'" class="mave-statamic-folder-count">{{ item.count === 1 ? '1 video' : item.count + ' videos' }}</span>
            </template>
            <template v-else>
              <span class="mave-statamic-media-icon" aria-hidden="true">
                <svg v-if="item.audio" width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"><path d="M3 10v4m4-8v12m5-15v18m5-15v12m4-8v4" /></svg>
                <svg v-else width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linejoin="round"><path d="M6 4v16l14-8z" /></svg>
              </span>
              <img v-if="!item.audio && item.poster" :src="item.poster" alt="" loading="lazy" @error="$event.currentTarget.hidden = true">
              <span class="mave-statamic-video-title">{{ item.name }}</span>
              <span v-if="item.audio" class="mave-statamic-audio-label">Audio</span>
            </template>
          </button>
        </template>
      </div>
      <p v-if="!loading && !failedPage && !items.length && trail.length" class="mave-statamic-empty">This folder is empty.</p>
    </div>

    <footer class="mave-statamic-library-footer">
      <nav v-if="page > 1 || hasMore" class="mave-statamic-pagination" aria-label="Library pages">
        <button type="button" class="mave-statamic-button" :aria-disabled="String(loading || page <= 1)" @click="changePage(-1)">Previous</button>
        <span aria-live="polite">{{ totalPages ? `Page ${page} of ${totalPages}` : `Page ${page}` }}</span>
        <button type="button" class="mave-statamic-button" :aria-disabled="String(loading || !hasMore)" @click="changePage(1)">Next</button>
      </nav>
      <p class="mave-sr-only" role="status">{{ loading ? 'Loading videos…' : '' }}</p>
    </footer>
  </div>
</template>

<script>
const audioTypes = new Set([
  'aac', 'aif', 'aiff', 'flac', 'm4a', 'm4b', 'mp3', 'oga', 'opus', 'wav', 'wave', 'wma',
]);

function isAudioOnly(embed) {
  const video = embed?.video;
  if (!video) return false;

  if (audioTypes.has(video.filetype?.toLowerCase())) return true;

  return (video.max_width === null || video.max_width === 0)
    && (video.max_height === null || video.max_height === 0)
    && embed.audio_tracks?.length > 0
    && !video.renditions?.some(rendition => rendition.type === 'video');
}

export default {
  props: {
    endpoint: { type: String, required: true },
    cdnEndpoint: { type: String, required: true },
    token: { type: String, required: true },
  },

  emits: ['select'],

  data() {
    return {
      trail: [],
      page: 1,
      totalPages: 0,
      hasMore: false,
      items: [],
      loading: true,
      failedPage: null,
      request: null,
    };
  },

  mounted() {
    this.loadPage(1, []);
  },

  beforeDestroy() {
    this.request?.abort();
  },

  beforeUnmount() {
    this.request?.abort();
  },

  methods: {
    thumbnailUrl(video, embed) {
      const poster = video.poster_image || embed.poster?.image_src || '';
      if (video.visibility !== 'public' || /\/thumbnail\.jpg$/.test(poster.split(/[?#]/, 1)[0])) {
        return poster;
      }

      if (!this.cdnEndpoint || !/^[a-z0-9]{15}$/i.test(video.id)) return poster;
      const spaceId = video.id.slice(0, 5);
      const base = this.cdnEndpoint
        .replace(/\$\{this\.spaceId\}|\$\{spaceId\}|\{spaceId\}/g, spaceId)
        .replace(/\/+$/, '');
      return `${base}/${video.id.slice(5)}/thumbnail.jpg`;
    },

    changePage(direction) {
      if (this.loading || (direction < 0 ? this.page <= 1 : !this.hasMore)) return;

      this.loadPage(this.page + direction, this.trail);
    },

    async loadPage(page, trail) {
      this.request?.abort();
      const request = new AbortController();
      this.request = request;
      this.loading = true;
      this.failedPage = null;
      this.$refs.results.scrollTop = 0;

      try {
        const url = new URL(`${this.endpoint.replace(/\/+$/, '')}/collection/${encodeURIComponent(this.token)}`);
        url.search = new URLSearchParams({ page, per_page: 25, order: 'newest' });
        if (trail.length) url.searchParams.set('embed', trail[trail.length - 1].id);
        const response = await fetch(url, { signal: request.signal });
        if (!response.ok) throw new Error('Could not load the library');

        const result = await response.json();
        if (request.signal.aborted) return;

        const videos = result.videos ?? result.embeds;
        if (!Array.isArray(videos) || (result.current_page !== undefined && result.current_page !== page)) {
          throw new Error('Invalid library page');
        }

        const folders = page === 1 ? result.collections ?? [] : [];
        const embeds = new Map((result.embeds ?? []).map(embed => [embed.id, embed]));
        this.items = [
          ...folders.map(folder => ({ id: folder.id, name: folder.name, count: folder.video_count, folder: true })),
          ...videos.map(video => {
            const embed = embeds.get(video.id) ?? video;
            const audio = isAudioOnly(embed);
            return {
              id: video.id,
              name: video.name ?? embed.name ?? video.id,
              audio,
              poster: audio ? '' : this.thumbnailUrl(video, embed),
            };
          }),
        ];
        this.trail = trail;
        this.page = page;
        this.totalPages = result.total_pages === undefined ? 0 : Math.max(page, result.total_pages);
        this.hasMore = result.has_more ?? (page < this.totalPages);
      } catch {
        if (!request.signal.aborted) this.failedPage = { page, trail };
      } finally {
        if (this.request === request) {
          this.request = null;
          this.loading = false;
        }
      }
    },
  },
};
</script>
