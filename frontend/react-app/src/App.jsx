import React from 'react'
import { Outlet, Link } from 'react-router-dom'
import './index.css'

export default function App() {
  return (
    <div>
      <header>
        <div style={{ display: 'flex', alignItems: 'center', gap: '12px' }}>
          <div style={{
            width: '40px',
            height: '40px',
            background: 'linear-gradient(135deg, var(--primary), var(--secondary))',
            borderRadius: '10px',
            display: 'flex',
            alignItems: 'center',
            justifyContent: 'center',
            fontWeight: 'bold',
            fontSize: '1.2rem'
          }}>T</div>
          <h1 style={{ margin: 0, fontSize: '1.5rem', letterSpacing: '-0.5px' }}>TrackCalib</h1>
        </div>
        <nav style={{ display: 'flex', gap: '24px' }}>
          <Link to="/" style={{ color: 'var(--text)', textDecoration: 'none', fontWeight: 500 }}>Dashboard</Link>
          <a href="/admin" style={{ color: 'var(--text-muted)', textDecoration: 'none', fontSize: '0.9rem' }}>Admin Panel</a>
        </nav>
      </header>

      <main style={{ marginTop: '40px', paddingBottom: '100px' }}>
        <Outlet />
      </main>

      <footer style={{
        position: 'fixed',
        bottom: 0,
        width: '100%',
        padding: '20px 40px',
        borderTop: '1px solid var(--border)',
        background: 'rgba(15, 23, 42, 0.8)',
        backdropFilter: 'blur(10px)',
        display: 'flex',
        justifyContent: 'space-between',
        fontSize: '0.8rem',
        color: 'var(--text-muted)'
      }}>
        <span>&copy; 2025 TrackCalib — ISO 17025 Certified Tracking Systems</span>
        <span>v1.0.0</span>
      </footer>
    </div>
  )
}
