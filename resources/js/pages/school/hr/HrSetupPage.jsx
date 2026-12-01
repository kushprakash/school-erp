import React, { useEffect, useState } from 'react';
import { Plus, Trash2 } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function HrSetupPage() {
    const [departments, setDepartments] = useState([]);
    const [designations, setDesignations] = useState([]);
    const [deptName, setDeptName] = useState('');
    const [desigName, setDesigName] = useState('');
    const [feedback, setFeedback] = useState(null);

    const loadData = async () => {
        const res = await apiRequest('/api/school/hr/setup');
        setDepartments(res.departments || []);
        setDesignations(res.designations || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleAdd = async (type, name, reset) => {
        if (!name.trim()) return;
        const res = await apiRequest(`/api/school/hr/setup/${type}`, {
            method: 'POST',
            body: JSON.stringify({ name }),
        });
        setFeedback({ type: 'success', text: res.message });
        reset('');
        loadData();
    };

    const handleDelete = async (type, id) => {
        await apiRequest(`/api/school/hr/setup/${type}/${id}`, { method: 'DELETE' });
        loadData();
    };

    return (
        <div className="row g-3">
            {feedback && <div className="col-12"><div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3 mb-0`}>{feedback.text}</div></div>}
            <div className="col-md-6">
                <div className="erp-section-card h-100">
                    <h6 className="fw-bold text-dark pb-2 mb-3 border-bottom">Departments</h6>
                    <form className="d-flex gap-2 mb-3" onSubmit={(e) => { e.preventDefault(); handleAdd('departments', deptName, setDeptName); }}>
                        <input type="text" className="form-control form-control-sm" placeholder="Department name..." value={deptName} onChange={(e) => setDeptName(e.target.value)} required />
                        <button type="submit" className="btn btn-erp-cyan btn-sm"><Plus size={14} /> Add</button>
                    </form>
                    <ul className="list-group list-group-flush">
                        {departments.map((d) => (
                            <li key={d.id} className="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span className="fw-semibold small">{d.name}</span>
                                <button type="button" onClick={() => handleDelete('departments', d.id)} className="btn btn-sm btn-light text-danger border"><Trash2 size={12} /></button>
                            </li>
                        ))}
                    </ul>
                </div>
            </div>
            <div className="col-md-6">
                <div className="erp-section-card h-100">
                    <h6 className="fw-bold text-dark pb-2 mb-3 border-bottom">Designations</h6>
                    <form className="d-flex gap-2 mb-3" onSubmit={(e) => { e.preventDefault(); handleAdd('designations', desigName, setDesigName); }}>
                        <input type="text" className="form-control form-control-sm" placeholder="Designation name..." value={desigName} onChange={(e) => setDesigName(e.target.value)} required />
                        <button type="submit" className="btn btn-erp-cyan btn-sm"><Plus size={14} /> Add</button>
                    </form>
                    <ul className="list-group list-group-flush">
                        {designations.map((d) => (
                            <li key={d.id} className="list-group-item d-flex justify-content-between align-items-center px-0">
                                <span className="fw-semibold small">{d.name}</span>
                                <button type="button" onClick={() => handleDelete('designations', d.id)} className="btn btn-sm btn-light text-danger border"><Trash2 size={12} /></button>
                            </li>
                        ))}
                    </ul>
                </div>
            </div>
        </div>
    );
}

