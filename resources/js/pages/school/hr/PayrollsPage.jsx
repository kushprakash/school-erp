import React, { useEffect, useState } from 'react';
import { Calculator, CheckCircle, Printer } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function PayrollsPage() {
    const [month, setMonth] = useState(new Date().toISOString().slice(0, 7));
    const [items, setItems] = useState([]);
    const [feedback, setFeedback] = useState(null);

    const loadData = async (m = month) => {
        const res = await apiRequest(`/api/school/hr/payrolls?month=${m}`);
        setItems(res.items || []);
    };

    useEffect(() => {
        loadData();
    }, []);

    const handleGenerate = async () => {
        const res = await apiRequest('/api/school/hr/payrolls/generate', {
            method: 'POST',
            body: JSON.stringify({ month }),
        });
        setFeedback({ type: 'success', text: res.message });
        loadData(month);
    };

    const handlePay = async (id) => {
        const res = await apiRequest(`/api/school/hr/payrolls/${id}/pay`, { method: 'POST' });
        setFeedback({ type: 'success', text: res.message });
        loadData(month);
    };

    return (
        <div className="erp-section-card p-0 overflow-hidden">
            <div className="px-4 py-3 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2 d-print-none">
                <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Monthly Payroll</h6>
                <div className="d-flex gap-2">
                    <input type="month" className="form-control form-control-sm" value={month} onChange={(e) => { setMonth(e.target.value); loadData(e.target.value); }} />
                    <button type="button" onClick={handleGenerate} className="btn btn-erp-cyan btn-sm"><Calculator size={14} /> Generate Payroll</button>
                    <button type="button" onClick={() => window.print()} className="btn btn-erp-outline btn-sm"><Printer size={14} /> Print</button>
                </div>
            </div>
            {feedback && <div className={`alert alert-${feedback.type} m-3 py-2 px-3 small rounded-3`}>{feedback.text}</div>}
            <div className="table-responsive">
                <table className="table table-modern align-middle mb-0">
                    <thead><tr><th>EMP CODE</th><th>EMPLOYEE</th><th>MONTH</th><th>BASIC</th><th>NET SALARY</th><th>STATUS</th><th className="text-end d-print-none">ACTION</th></tr></thead>
                    <tbody>
                        {items.length === 0 ? (
                            <tr><td colSpan={7} className="text-center py-4 text-muted">No payroll generated for {month}.</td></tr>
                        ) : items.map((p) => (
                            <tr key={p.id}>
                                <td className="fw-bold">{p.employee?.employee_code || '—'}</td>
                                <td>{p.employee ? `${p.employee.first_name} ${p.employee.last_name || ''}` : `#${p.employee_id}`}</td>
                                <td>{p.month}</td>
                                <td>₹{p.basic_salary}</td>
                                <td className="fw-bold text-success">₹{p.net_salary}</td>
                                <td><span className={`badge ${p.status === 'paid' ? 'bg-success-subtle text-success' : 'bg-warning-subtle text-warning'}`}>{p.status}</span></td>
                                <td className="text-end d-print-none">
                                    {p.status !== 'paid' && (
                                        <button type="button" onClick={() => handlePay(p.id)} className="btn btn-sm btn-light border text-success">
                                            <CheckCircle size={13} /> Mark Paid
                                        </button>
                                    )}
                                </td>
                            </tr>
                        ))}
                    </tbody>
                </table>
            </div>
        </div>
    );
}
