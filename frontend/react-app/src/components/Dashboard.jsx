import React, { useState, useEffect } from 'react';

const Dashboard = () => {
  const [jobs, setJobs] = useState([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    // Mocking API call for now to demonstrate UI
    const mockJobs = [
      { id: 1, equipment: { name: 'Gas Detector X1', serial_number: 'SN-001' }, technician: { first_name: 'John', last_name: 'Doe' }, status: 'in_progress', scheduled_at: '2025-12-30 10:00:00' },
      { id: 2, equipment: { name: 'Multi-Gas Monitor', serial_number: 'SN-002' }, technician: { first_name: 'Jane', last_name: 'Smith' }, status: 'completed', scheduled_at: '2025-12-28 09:00:00' },
      { id: 3, equipment: { name: 'Oxygen Sensor', serial_number: 'SN-003' }, technician: null, status: 'scheduled', scheduled_at: '2026-01-05 14:00:00' },
    ];
    
    setTimeout(() => {
      setJobs(mockJobs);
      setLoading(false);
    }, 1000);
  }, []);

  if (loading) return <div style={{ textAlign: 'center', padding: '50px' }}>Loading TrackCalib...</div>;

  return (
    <div style={{ padding: '0 40px' }}>
      <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'flex-end', marginBottom: '20px' }}>
        <div>
          <h2 style={{ margin: 0, fontSize: '2rem' }}>Calibration Jobs</h2>
          <p style={{ color: 'var(--text-muted)' }}>ISO 17025 Compliant Tracking</p>
        </div>
        <div className="glass-card" style={{ padding: '10px 20px', display: 'flex', gap: '20px' }}>
          <div><strong>Total:</strong> {jobs.length}</div>
          <div style={{ color: '#10b981' }}><strong>Active:</strong> {jobs.filter(j => j.status === 'in_progress').length}</div>
        </div>
      </div>

      <div className="grid-jobs">
        {jobs.map(job => (
          <div key={job.id} className="glass-card job-card">
            <div style={{ display: 'flex', justifyContent: 'space-between', marginBottom: '15px' }}>
              <span className={`badge badge-${job.status}`}>{job.status.replace('_', ' ')}</span>
              <span style={{ color: 'var(--text-muted)', fontSize: '0.85rem' }}>#{job.id}</span>
            </div>
            
            <h3 style={{ margin: '0 0 5px 0' }}>{job.equipment.name}</h3>
            <p style={{ color: 'var(--text-muted)', margin: '0 0 15px 0', fontSize: '0.9rem' }}>S/N: {job.equipment.serial_number}</p>
            
            <div style={{ borderTop: '1px solid var(--border)', paddingTop: '15px', marginTop: 'auto' }}>
              <div style={{ marginBottom: '8px', fontSize: '0.9rem' }}>
                <span style={{ color: 'var(--text-muted)' }}>Technician:</span> {job.technician ? `${job.technician.first_name} ${job.technician.last_name}` : 'Unassigned'}
              </div>
              <div style={{ fontSize: '0.9rem' }}>
                <span style={{ color: 'var(--text-muted)' }}>Scheduled:</span> {new Date(job.scheduled_at).toLocaleDateString()}
              </div>
            </div>
            
            {job.status === 'completed' && (
              <button className="btn-primary" style={{ width: '100%', marginTop: '20px' }}>
                Download Certificate
              </button>
            )}
          </div>
        ))}
      </div>
    </div>
  );
};

export default Dashboard;
