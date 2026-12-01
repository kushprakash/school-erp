import React, { useEffect, useState } from 'react';
import { MapPin } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function TransportGpsPage() {
    const [vehicles, setVehicles] = useState([]);
    useEffect(() => {
        apiRequest('/api/school/transport/gps').then((res) => setVehicles(res.vehicles || []));
    }, []);
    return (
        <div className="erp-section-card">
            <h6 className="fw-bold text-dark pb-3 mb-3 border-bottom" style={{ fontSize: '15px' }}>Live GPS Fleet Tracking</h6>
            <div className="row g-3">
                {vehicles.length === 0 ? (
                    <div className="col-12 text-muted text-center py-4">No vehicles registered for GPS tracking.</div>
                ) : vehicles.map((v) => (
                    <div key={v.id} className="col-md-4">
                        <div className="border rounded-3 p-3">
                            <div className="d-flex justify-content-between align-items-center mb-1">
                                <span className="fw-bold">{v.vehicle_number}</span>
                                <span className="badge bg-success-subtle text-success"><MapPin size={11} /> Online</span>
                            </div>
                            <div className="small text-muted">Model: {v.vehicle_model || 'Bus'} &bull; Capacity: {v.capacity || '-'}</div>
                        </div>
                    </div>
                ))}
            </div>
        </div>
    );
}

