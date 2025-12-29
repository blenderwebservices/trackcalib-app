import React, { useEffect, useState } from 'react'
import { Link } from 'react-router-dom'
import { fetchJobs, updateStatus } from '../api'

export default function JobsList() {
  const [jobs, setJobs] = useState([])
  const [meta, setMeta] = useState(null)
  const [loading, setLoading] = useState(false)
  const [statusFilter, setStatusFilter] = useState('')

  useEffect(() => {
    load()
  }, [statusFilter])

  async function load() {
    setLoading(true)
    try {
      const data = await fetchJobs({ status: statusFilter || undefined, per_page: 25 })
      setJobs(data.data || data)
      setMeta({ ...data })
    } catch (err) {
      console.error(err)
      alert('Error loading jobs')
    } finally {
      setLoading(false)
    }
  }

  async function markCompleted(id) {
    if (!confirm('Mark as completed?')) return
    try {
      await updateStatus(id, 'completed')
      load()
    } catch (err) {
      console.error(err)
      alert('Failed to mark completed')
    }
  }

  return (
    <div style={{ padding: '0 40px' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-end', marginBottom: '30px' }}>
        <div>
          <h2 style={{ margin: 0, fontSize: '2rem' }}>Calibration Jobs</h2>
          <p style={{ color: 'var(--text-muted)' }}>ISO 17025 Tracked Equipment</p>
        </div>
        <div style={{ display: 'flex', gap: '15px', alignItems: 'center' }}>
          <label style={{ fontSize: '0.9rem', color: 'var(--text-muted)' }}>Filter:</label>
          <select
            value={statusFilter}
            onChange={(e) => setStatusFilter(e.target.value)}
            style={{
              background: 'var(--surface)',
              color: 'var(--text)',
              border: '1px solid var(--border)',
              padding: '8px 12px',
              borderRadius: '8px'
            }}
          >
            <option value="">All Statuses</option>
            <option value="scheduled">Scheduled</option>
            <option value="in_progress">In Progress</option>
            <option value="completed">Completed</option>
            <option value="cancelled">Cancelled</option>
          </select>
        </div>
      </div>

      {loading ? (
        <div style={{ textAlign: 'center', padding: '50px' }}>Loading jobs...</div>
      ) : (
        <div className="glass-card" style={{ padding: 0, overflow: 'hidden' }}>
          <table style={{ width: '100%', borderCollapse: 'collapse', textAlign: 'left' }}>
            <thead>
              <tr style={{ borderBottom: '1px solid var(--border)', background: 'rgba(255,255,255,0.03)' }}>
                <th style={{ padding: '15px 20px' }}>Equipment</th>
                <th style={{ padding: '15px 20px' }}>Technician</th>
                <th style={{ padding: '15px 20px' }}>Status</th>
                <th style={{ padding: '15px 20px' }}>Scheduled</th>
                <th style={{ padding: '15px 20px' }}>Actions</th>
              </tr>
            </thead>
            <tbody>
              {jobs.length === 0 && (
                <tr>
                  <td colSpan="5" style={{ padding: '40px', textAlign: 'center', color: 'var(--text-muted)' }}>No calibration jobs found.</td>
                </tr>
              )}
              {jobs.map((job) => (
                <tr key={job.id} style={{ borderBottom: '1px solid var(--border)' }}>
                  <td style={{ padding: '15px 20px' }}>
                    <div style={{ fontWeight: 600 }}>{job.equipment?.name}</div>
                    <div style={{ fontSize: '0.8rem', color: 'var(--text-muted)' }}>SN: {job.equipment?.serial_number}</div>
                  </td>
                  <td style={{ padding: '15px 20px' }}>
                    {job.technician ? `${job.technician.first_name} ${job.technician.last_name}` : <span style={{ color: 'var(--text-muted)' }}>Unassigned</span>}
                  </td>
                  <td style={{ padding: '15px 20px' }}>
                    <span className={`badge badge-${job.status}`}>{job.status.replace('_', ' ')}</span>
                  </td>
                  <td style={{ padding: '15px 20px', color: 'var(--text-muted)', fontSize: '0.9rem' }}>
                    {job.scheduled_at ? new Date(job.scheduled_at).toLocaleDateString() : '---'}
                  </td>
                  <td style={{ padding: '15px 20px' }}>
                    <div style={{ display: 'flex', gap: '10px' }}>
                      <Link to={`/jobs/${job.id}`} className="btn-primary" style={{ textDecoration: 'none', fontSize: '0.8rem', padding: '6px 12px' }}>Details</Link>
                      {job.status !== 'completed' && (
                        <button onClick={() => markCompleted(job.id)} style={{ background: 'transparent', border: '1px solid var(--primary)', color: 'var(--primary)', padding: '6px 12px', borderRadius: '8px', cursor: 'pointer', fontSize: '0.8rem' }}>
                          Complete
                        </button>
                      )}
                    </div>
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      )}
    </div>
  )
}
