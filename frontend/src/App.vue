<script setup lang="ts">
import { computed, ref } from 'vue'
import { API_BASE_URL } from './config'

interface AdCode {
  html_url: string
  script_url: string
  index_html: string
  scripts_js: string
}

interface Advertisement {
  id: number
  text: string
  target_url: string | null
  image_url: string
  impressions: number
  clicks: number
  code: AdCode
}

const text = ref('')
const targetUrl = ref('')
const imageFile = ref<File | null>(null)
const imagePreview = ref<string | null>(null)

const submitting = ref(false)
const error = ref<string | null>(null)
const result = ref<Advertisement | null>(null)
const copied = ref<string | null>(null)

const dashboardUrl = `${API_BASE_URL}/dashboard`

const canSubmit = computed(
  () => !!imageFile.value && text.value.trim().length > 0 && !submitting.value,
)

function onFileChange(event: Event) {
  const input = event.target as HTMLInputElement
  const file = input.files?.[0] ?? null
  imageFile.value = file
  imagePreview.value = file ? URL.createObjectURL(file) : null
}

async function submit() {
  if (!imageFile.value) return

  submitting.value = true
  error.value = null
  result.value = null

  try {
    const form = new FormData()
    form.append('text', text.value)
    form.append('image', imageFile.value)
    if (targetUrl.value.trim()) {
      form.append('target_url', targetUrl.value.trim())
    }

    const response = await fetch(`${API_BASE_URL}/api/advertisements`, {
      method: 'POST',
      headers: { Accept: 'application/json' },
      body: form,
    })

    if (!response.ok) {
      const payload = await response.json().catch(() => null)
      throw new Error(payload?.message ?? `Request failed (${response.status})`)
    }

    const payload = (await response.json()) as { data: Advertisement }
    result.value = payload.data
  } catch (e) {
    error.value =
      e instanceof Error ? e.message : 'Something went wrong while creating the advertisement.'
  } finally {
    submitting.value = false
  }
}

async function copy(value: string, key: string) {
  try {
    await navigator.clipboard.writeText(value)
    copied.value = key
    setTimeout(() => (copied.value = null), 1500)
  } catch {
    /* clipboard not available */
  }
}

function reset() {
  result.value = null
  text.value = ''
  targetUrl.value = ''
  imageFile.value = null
  imagePreview.value = null
}
</script>

<template>
  <main class="page">
    <header class="header">
      <div>
        <h1>Advertisement Builder</h1>
        <p class="muted">Combine an image and text into embeddable advertisement code.</p>
      </div>
      <a class="link" :href="dashboardUrl" target="_blank" rel="noopener">Open dashboard →</a>
    </header>

    <!-- Builder form -->
    <section v-if="!result" class="card">
      <form class="form" @submit.prevent="submit">
        <label class="field">
          <span class="label">Image</span>
          <input type="file" accept="image/*" @change="onFileChange" />
        </label>

        <div v-if="imagePreview" class="preview">
          <img :src="imagePreview" alt="Selected image preview" />
        </div>

        <label class="field">
          <span class="label">Text</span>
          <input v-model="text" type="text" maxlength="255" placeholder="Your advertisement text" />
        </label>

        <label class="field">
          <span class="label">Target URL <em class="muted">(optional)</em></span>
          <input v-model="targetUrl" type="url" placeholder="https://example.com" />
        </label>

        <p v-if="error" class="error">{{ error }}</p>

        <button class="btn" type="submit" :disabled="!canSubmit">
          {{ submitting ? 'Generating…' : 'Generate advertisement code' }}
        </button>
      </form>
    </section>

    <!-- Generated result -->
    <section v-else class="result">
      <div class="card">
        <div class="result-head">
          <h2>Advertisement #{{ result.id }} created</h2>
          <button class="btn ghost" type="button" @click="reset">Create another</button>
        </div>

        <div class="result-grid">
          <div>
            <h3>Live preview</h3>
            <iframe
              class="ad-frame"
              :src="result.code.html_url"
              title="Advertisement preview"
            ></iframe>
            <p class="muted small">
              <a :href="result.code.html_url" target="_blank" rel="noopener">index.html</a>
              ·
              <a :href="result.code.script_url" target="_blank" rel="noopener">scripts.js</a>
            </p>
          </div>

          <div class="links">
            <h3>How to use</h3>
            <p class="muted small">
              Host the two files together, or embed the ad directly with:
            </p>
            <pre class="code small"><code>&lt;iframe src="{{ result.code.html_url }}"
        width="300" height="320"
        frameborder="0"&gt;&lt;/iframe&gt;</code></pre>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="code-head">
          <h3>index.html</h3>
          <button class="btn ghost small" type="button" @click="copy(result.code.index_html, 'html')">
            {{ copied === 'html' ? 'Copied!' : 'Copy' }}
          </button>
        </div>
        <pre class="code"><code>{{ result.code.index_html }}</code></pre>
      </div>

      <div class="card">
        <div class="code-head">
          <h3>scripts.js</h3>
          <button class="btn ghost small" type="button" @click="copy(result.code.scripts_js, 'js')">
            {{ copied === 'js' ? 'Copied!' : 'Copy' }}
          </button>
        </div>
        <pre class="code"><code>{{ result.code.scripts_js }}</code></pre>
      </div>
    </section>
  </main>
</template>

<style scoped>
.page {
  max-width: 900px;
  margin: 0 auto;
  padding: 32px 20px 64px;
  text-align: left;
}
.header {
  display: flex;
  align-items: flex-start;
  justify-content: space-between;
  gap: 16px;
  margin-bottom: 24px;
}
h1 {
  font-size: 26px;
  margin: 0 0 4px;
}
h2 {
  font-size: 18px;
  margin: 0;
}
h3 {
  font-size: 14px;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #6b7280;
  margin: 0 0 8px;
}
.muted {
  color: #9ca3af;
}
.small {
  font-size: 13px;
}
.link {
  white-space: nowrap;
}
.card {
  background: #1c1c1f;
  border: 1px solid #2c2c30;
  border-radius: 12px;
  padding: 20px;
  margin-bottom: 16px;
}
.form {
  display: flex;
  flex-direction: column;
  gap: 16px;
}
.field {
  display: flex;
  flex-direction: column;
  gap: 6px;
}
.label {
  font-size: 13px;
  color: #cbd5e1;
}
input[type='text'],
input[type='url'] {
  width: 100%;
  padding: 10px 12px;
  border-radius: 8px;
  border: 1px solid #3a3a40;
  background: #141416;
  color: inherit;
  font-size: 14px;
}
input[type='file'] {
  font-size: 14px;
}
.preview img {
  max-width: 220px;
  max-height: 160px;
  border-radius: 8px;
  border: 1px solid #2c2c30;
  object-fit: cover;
}
.btn {
  align-self: flex-start;
  padding: 10px 16px;
  border-radius: 8px;
  border: 1px solid transparent;
  background: #2563eb;
  color: #fff;
  font-weight: 600;
  cursor: pointer;
}
.btn:disabled {
  opacity: 0.5;
  cursor: not-allowed;
}
.btn.ghost {
  background: transparent;
  border-color: #3a3a40;
  color: #cbd5e1;
  font-weight: 500;
}
.btn.small {
  padding: 6px 12px;
  font-size: 13px;
}
.error {
  color: #f87171;
  margin: 0;
  font-size: 14px;
}
.result-head,
.code-head {
  display: flex;
  align-items: center;
  justify-content: space-between;
  gap: 12px;
  margin-bottom: 12px;
}
.result-grid {
  display: grid;
  grid-template-columns: 320px 1fr;
  gap: 24px;
}
@media (max-width: 700px) {
  .result-grid {
    grid-template-columns: 1fr;
  }
}
.ad-frame {
  width: 300px;
  max-width: 100%;
  height: 320px;
  border: 1px solid #2c2c30;
  border-radius: 10px;
  background: #fff;
}
.code {
  margin: 0;
  padding: 14px;
  background: #0e0e10;
  border: 1px solid #2c2c30;
  border-radius: 8px;
  overflow: auto;
  max-height: 320px;
  font-size: 12.5px;
  line-height: 1.5;
  white-space: pre;
}
code {
  font-family: "SFMono-Regular", Menlo, Consolas, monospace;
}
</style>
