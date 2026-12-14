<script setup>
import { ref, computed, onMounted, onUnmounted } from 'vue'
import { useMovieStore } from '@/stores/MovieStore'

const movieStore = useMovieStore()
const currentIndex = ref(0)
let timer = null

const slides = computed(() => movieStore.movies.slice(0, 5))

function nextSlide() {
  if (!slides.value.length) return
  currentIndex.value = (currentIndex.value + 1) % slides.value.length
}

function prevSlide() {
  if (!slides.value.length) return
  currentIndex.value = (currentIndex.value - 1 + slides.value.length) % slides.value.length
}

onMounted(() => {
  if (!movieStore.movies.length) {
    movieStore.fetchMovies()
  }
  timer = setInterval(nextSlide, 5000)
})

onUnmounted(() => {
  clearInterval(timer)
})
</script>

<template>
  <div v-if="slides.length" class="carousel">
    <div
      class="slide"
      :style="{ backgroundImage: `url(${slides[currentIndex].thumbnail})` }"
    >
      <div class="overlay">
        <div class="content">
          <span class="badge">★ {{ slides[currentIndex].ratings }} / 10</span>
          <h2>{{ slides[currentIndex].title }}</h2>
          <p>{{ slides[currentIndex].synopsis }}</p>
        </div>
      </div>
    </div>

    <button type="button" class="nav prev" @click="prevSlide">‹</button>
    <button type="button" class="nav next" @click="nextSlide">›</button>

    <div class="dots">
      <button
        v-for="(slide, idx) in slides"
        :key="slide.id"
        type="button"
        class="dot"
        :class="{ active: idx === currentIndex }"
        @click="currentIndex = idx"
      />
    </div>
  </div>
</template>

<style scoped>
.carousel {
  position: relative;
  width: 100%;
  height: 520px;
  overflow: hidden;
  border-radius: 12px;
  margin-bottom: 24px;
}

.slide {
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  transition: background-image 0.4s ease;
}

.overlay {
  width: 100%;
  height: 100%;
  background: linear-gradient(to top, rgba(0, 0, 0, 0.85), rgba(0, 0, 0, 0.2));
  display: flex;
  align-items: flex-end;
  padding: 32px;
  box-sizing: border-box;
}

.content {
  max-width: 600px;
  color: #ffffff;
}

.badge {
  display: inline-block;
  background: #f59e0b;
  color: #111827;
  font-weight: 700;
  font-size: 13px;
  padding: 4px 10px;
  border-radius: 999px;
  margin-bottom: 10px;
}

.content h2 {
  margin: 0 0 8px;
  font-size: 28px;
}

.content p {
  margin: 0;
  font-size: 14px;
  line-height: 1.5;
  color: #e5e7eb;
}

.nav {
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0, 0, 0, 0.5);
  color: #ffffff;
  border: none;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  font-size: 24px;
  cursor: pointer;
}

.prev { left: 16px; }
.next { right: 16px; }

.dots {
  position: absolute;
  bottom: 14px;
  right: 24px;
  display: flex;
  gap: 8px;
}

.dot {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  border: none;
  background: rgba(255, 255, 255, 0.4);
  cursor: pointer;
  padding: 0;
}

.dot.active {
  background: #ffffff;
}
</style>
