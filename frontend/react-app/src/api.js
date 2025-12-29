const API_BASE = '/api/v1'

export async function fetchJobs({ status, page, per_page } = {}) {
  const params = new URLSearchParams()
  if (status) params.append('status', status)
  if (page) params.append('page', page)
  if (per_page) params.append('per_page', per_page)

  const res = await fetch(`${API_BASE}/calibration-jobs?${params.toString()}`, {
    credentials: 'include',
  })
  if (!res.ok) throw new Error('Failed to fetch jobs')
  return res.json()
}

export async function fetchJob(id) {
  const res = await fetch(`${API_BASE}/calibration-jobs/${id}`, { credentials: 'include' })
  if (!res.ok) throw new Error('Failed to fetch job')
  return res.json()
}

export async function updateStatus(id, status) {
  const res = await fetch(`${API_BASE}/calibration-jobs/${id}/status`, {
    method: 'PATCH',
    credentials: 'include',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ status }),
  })
  if (!res.ok) throw new Error('Failed to update status')
  return res.json()
}

export async function uploadCertificate(id, file) {
  const fd = new FormData()
  fd.append('certificate', file)
  const res = await fetch(`${API_BASE}/calibration-jobs/${id}/certificate`, {
    method: 'POST',
    credentials: 'include',
    body: fd,
  })
  if (!res.ok) throw new Error('Failed to upload certificate')
  return res.json()
}
