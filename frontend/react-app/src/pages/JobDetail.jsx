import React, { useEffect, useState } from 'react'
import { useParams, Link, useNavigate } from 'react-router-dom'
import { fetchJob, updateStatus, uploadCertificate } from '../api'

export default function JobDetail() {
  const { id } = useParams()
  const navigate = useNavigate()
  const [job, setJob] = useState(null)
  const [loading, setLoading] = useState(true)
  const [file, setFile] = useState(null)

  useEffect(() => {
    load()
  }, [id])

  async function load() {
    setLoading(true)
    try {
      const data = await fetchJob(id)
      setJob(data)
    } catch (err) {
      console.error(err)
      alert('Error loading job')
    } finally {
      setLoading(false)
    }
  }

  async function markCompleted() {
    if (!confirm('Mark as completed?')) return
    try {
      await updateStatus(id, 'completed')
      load()
    } catch (err) {
      console.error(err)
      alert('Failed to update status')
    }
  }

  async function handleUpload(e) {
    e.preventDefault()
    if (!file) return alert('Choose a file')
    try {
      await uploadCertificate(id, file)
      setFile(null)
      load()
      alert('Uploaded')
    } catch (err) {
      console.error(err)
      alert('Upload failed')
    }
  }

  if (loading) return <div>Loading...</div>
  if (!job) return <div>Not found</div>

  return (
    <div style={{ maxWidth: '800px', margin: '0 auto', padding: '0 20px' }}>
      <button onClick={() => navigate(-1)} style={{ background: 'transparent', border: 'none', color: 'var(--text-muted)', cursor: 'pointer', marginBottom: '20px', display: 'flex', alignItems: 'center', gap: '8px' }}>
        &larr; Back to Dashboard
      </button>

      <div className="glass-card">
        <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-start', marginBottom: '30px' }}>
          <div>
            <h2 style={{ margin: '0 0 5px 0', fontSize: '1.8rem' }}>Job #{job.id}</h2>
            <p style={{ color: 'var(--text-muted)', margin: 0 }}>Reference ID: CAL-{job.id.toString().padStart(5, '0')}</p>
          </div>
          <span className={`badge badge-${job.status}`}>{job.status.replace('_', ' ')}</span>
        </div>

        <div style={{ display: 'grid', gridTemplateColumns: '1fr 1fr', gap: '30px', marginBottom: '40px' }}>
          <div>
            <h4 style={{ color: 'var(--text-muted)', marginBottom: '10px', textTransform: 'uppercase', fontSize: '0.75rem', letterSpacing: '1px' }}>Equipment Details</h4>
            <div style={{ fontSize: '1.1rem', fontWeight: 600 }}>{job.equipment?.name}</div>
            <div style={{ color: 'var(--text-muted)' }}>Model: {job.equipment?.model || 'N/A'}</div>
            <div style={{ color: 'var(--text-muted)' }}>S/N: {job.equipment?.serial_number}</div>
          </div>
          <div>
            <h4 style={{ color: 'var(--text-muted)', marginBottom: '10px', textTransform: 'uppercase', fontSize: '0.75rem', letterSpacing: '1px' }}>Technician & Date</h4>
            <div style={{ fontSize: '1.1rem', fontWeight: 600 }}>{job.technician ? `${job.technician.first_name} ${job.technician.last_name}` : 'Unassigned'}</div>
            <div style={{ color: 'var(--text-muted)' }}>Scheduled: {job.scheduled_at ? new Date(job.scheduled_at).toLocaleDateString() : 'N/A'}</div>
            {job.completed_at && <div style={{ color: '#10b981' }}>Completed: {new Date(job.completed_at).toLocaleDateString()}</div>}
          </div>
        </div>

        <div style={{ marginBottom: '40px' }}>
          <h4 style={{ color: 'var(--text-muted)', marginBottom: '10px', textTransform: 'uppercase', fontSize: '0.75rem', letterSpacing: '1px' }}>Calibration Notes</h4>
          <div style={{ background: 'rgba(0,0,0,0.2)', padding: '20px', borderRadius: '12px', border: '1px solid var(--border)', minHeight: '80px' }}>
            {job.notes || 'No notes provided for this job.'}
          </div>
        </div>

        {job.certificate_path && (
          <div style={{ marginBottom: '40px', padding: '20px', background: 'rgba(99, 102, 241, 0.1)', borderRadius: '12px', border: '1px solid var(--primary)', display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
            <div>
              <div style={{ fontWeight: 600 }}>ISO 17025 Certificate Ready</div>
              <div style={{ fontSize: '0.8rem', color: 'var(--text-muted)' }}>Click the button to download the official calibration record.</div>
            </div>
            <a href={`/storage/${job.certificate_path}`} target="_blank" rel="noreferrer" className="btn-primary" style={{ textDecoration: 'none' }}>
              Download PDF
            </a>
          </div>
        )}

        <div style={{ display: 'flex', gap: '20px', flexWrap: 'wrap' }}>
          {job.status !== 'completed' && (
            <button onClick={markCompleted} className="btn-primary">
              Mark as Completed
            </button>
          )}

          <form onSubmit={handleUpload} encType="multipart/form-data" style={{ display: 'flex', gap: '10px' }}>
            <input
              type="file"
              onChange={(e) => setFile(e.target.files[0])}
              style={{ padding: '8px', background: 'var(--surface)', border: '1px solid var(--border)', borderRadius: '8px', color: 'var(--text)', fontSize: '0.8rem' }}
            />
            <button type="submit" style={{ background: 'transparent', border: '1px solid var(--text-muted)', color: 'var(--text)', padding: '10px 20px', borderRadius: '8px', cursor: 'pointer' }}>
              Upload Certificate
            </button>
          </form>
        </div>
      </div>
    </div>
  )
}
