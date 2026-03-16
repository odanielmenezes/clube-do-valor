<template>
  <main class="dashboard-shell">
    <header class="hero">
      <div>
        <p class="eyebrow">Sistema de Orquestração de Portfólio</p>
        <h1>Dashboard do Consultor</h1>
        <p class="muted">Acompanhe consolidação e auditoria em tempo real.</p>
      </div>
      <div class="client-pill">Cliente #{{ clientId }}</div>
    </header>

    <div v-if="portfolio?.partial_data" class="alert-warning">
      Alguns dados podem estar incompletos porque uma corretora não respondeu.
    </div>

    <div v-if="portfolioError" class="alert-error">
      Não foi possível carregar o portfólio agora.
    </div>

    <PortfolioSummary :loading="loadingPortfolio" :portfolio="portfolio" />

    <div class="content-grid">
      <AssetsTable :loading="loadingPortfolio" :assets="portfolio?.assets || []" />
      <AuditSection :status="reportStatus" @generate="handleGenerateReport" @view="openReport" />
    </div>

    <ReportModal
      :open="isReportModalOpen"
      :data="reportData"
      :generated-at="reportGeneratedAt"
      @close="isReportModalOpen = false"
    />
  </main>
</template>

<script setup>
import axios from 'axios'
import { onBeforeUnmount, onMounted, ref } from 'vue'
import AssetsTable from '../components/AssetsTable.vue'
import AuditSection from '../components/AuditSection.vue'
import PortfolioSummary from '../components/PortfolioSummary.vue'
import ReportModal from '../components/ReportModal.vue'

const queryClientId = Number(new URLSearchParams(globalThis.location.search).get('client_id'))
const clientId = Number.isFinite(queryClientId) && queryClientId > 0 ? queryClientId : 1
const loadingPortfolio = ref(true)
const portfolioError = ref(false)
const portfolio = ref(null)

const reportId = ref(null)
const reportStatus = ref('idle')
const reportData = ref(null)
const reportGeneratedAt = ref('-')
const isReportModalOpen = ref(false)

let pollingHandle = null

const unwrapResource = (payload) => {
  if (!payload || typeof payload !== 'object') {
    return payload
  }

  const keys = Object.keys(payload)
  if (keys.length === 1 && keys[0] === 'data') {
    return payload.data
  }

  return payload
}

const onRequestError = (error) => {
  console.error(error)
}

const fetchPortfolio = async () => {
  loadingPortfolio.value = true
  portfolioError.value = false

  try {
    const response = await axios.get(`/api/v1/portfolio/${clientId}`)
    portfolio.value = unwrapResource(response.data)
  } catch (error) {
    onRequestError(error)
    portfolioError.value = true
  } finally {
    loadingPortfolio.value = false
  }
}

const stopPolling = () => {
  if (pollingHandle) {
    clearInterval(pollingHandle)
    pollingHandle = null
  }
}

const checkReportStatus = async () => {
  if (!reportId.value) {
    return
  }

  try {
    const response = await axios.get(`/api/v1/reports/${reportId.value}/status`)
    const payload = unwrapResource(response.data)
    reportStatus.value = payload.status

    if (payload.status === 'completed') {
      reportData.value = payload.data || null
      reportGeneratedAt.value = new Date().toLocaleString('pt-BR')
      stopPolling()
    }

    if (payload.status === 'failed') {
      stopPolling()
    }
  } catch (error) {
    onRequestError(error)
    reportStatus.value = 'failed'
    stopPolling()
  }
}

const startPolling = () => {
  stopPolling()
  pollingHandle = setInterval(checkReportStatus, 3000)
}

const handleGenerateReport = async () => {
  try {
    reportStatus.value = 'pending'
    const response = await axios.post(`/api/v1/portfolio/${clientId}/report`)
    reportId.value = response.data.report_id
    reportData.value = null
    isReportModalOpen.value = false
    startPolling()
    await checkReportStatus()
  } catch (error) {
    onRequestError(error)
    reportStatus.value = 'failed'
    stopPolling()
  }
}

const openReport = () => {
  if (reportStatus.value === 'completed' && reportData.value) {
    isReportModalOpen.value = true
  }
}

onMounted(fetchPortfolio)
onBeforeUnmount(stopPolling)
</script>
