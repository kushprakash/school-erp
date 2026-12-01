import React, { useEffect, useState } from 'react';
import { Printer } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function DemandSlipPage() {
    const [classes, setClasses] = useState([]);
    const [sections, setSections] = useState([]);
    const [classId, setClassId] = useState('');
    const [sectionId, setSectionId] = useState('');
    const [month, setMonth] = useState(new Date().toISOString().slice(0, 7));
    const [students, setStudents] = useState([]);
    const [selected, setSelected] = useState([]);
    const [slips, setSlips] = useState(null);
    const [meta, setMeta] = useState(null);
    const [loading, setLoading] = useState(false);

    const loadStudents = async () => {
        const params = new URLSearchParams();
        if (classId) params.set('class_id', classId);
        if (sectionId) params.set('section_id', sectionId);
        const res = await apiRequest(`/api/school/fees/demand-slip?${params.toString()}`);
        setClasses(res.classes || []);
        setSections(res.sections || []);
        setStudents(res.students || []);
        setSelected([]);
    };

    useEffect(() => {
        loadStudents();
    }, []);

    const generateSlips = async () => {
        setLoading(true);
        try {
            const res = await apiRequest('/api/school/fees/demand-slip/generate', {
                method: 'POST',
                body: JSON.stringify({ student_ids: selected, month }),
            });
            setSlips(res.slips || []);
            setMeta(res.meta || null);
        } finally {
            setLoading(false);
        }
    };

    if (slips) {
        const handlePrintSlips = () => {
            const leftLogo = meta?.left_logo ? new URL(meta.left_logo, window.location.origin).href : '';
            const rightLogo = meta?.right_logo ? new URL(meta.right_logo, window.location.origin).href : '';
            const schoolName = meta?.school_name || 'School';
            const schoolMeta = [meta?.address, meta?.phone].filter(Boolean).join(' • ');

            const cardsHtml = slips.map((slip) => {
                const fatherName = slip.student?.family?.father_name || slip.student?.father_name || '';
                const rawAddr = slip.student?.family?.address || slip.student?.address || '';
                const shortAddr = rawAddr.length > 55 ? `${rawAddr.slice(0, 55).trim()}...` : rawAddr;
                const clsName = (slip.student?.current_academic?.school_class?.name || '—').replace(/^class\s+/i, '');
                const secName = slip.student?.current_academic?.section?.name ? ` - ${slip.student.current_academic.section.name}` : '';
                const feeRows = (slip.target_month?.fee_items || []).length === 0
                    ? `<tr><td colspan="4" style="text-align:center;color:#666;">No fee heads for this month</td></tr>`
                    : (slip.target_month?.fee_items || []).map((row) => `
                        <tr>
                            <td>${row.type_name}</td>
                            <td style="text-align:right;">₹${row.amount}</td>
                            <td style="text-align:right;color:#15803d;">₹${row.paid}</td>
                            <td style="text-align:right;font-weight:600;">₹${row.due}</td>
                        </tr>
                    `).join('');

                return `
                    <div class="slip-card">
                        <div class="hdr">
                            <div class="hdr-logo">${leftLogo ? `<img src="${leftLogo}" alt="Logo" />` : ''}</div>
                            <div class="hdr-center">
                                <div class="school-name">${schoolName}</div>
                                ${meta?.affiliated_code ? `<div class="session">Affiliated Code: ${meta.affiliated_code}</div>` : ''}
                                ${meta?.tagline ? `<div class="tagline">${meta.tagline}</div>` : ''}
                                ${schoolMeta ? `<div class="school-meta">${schoolMeta}</div>` : ''}
                                ${meta?.session_name ? `<div class="session">Session: ${meta.session_name}</div>` : ''}
                                <div class="badge-title">DEMAND SLIP</div>
                            </div>
                            <div class="hdr-logo">${rightLogo ? `<img src="${rightLogo}" alt="Logo" />` : ''}</div>
                        </div>
                        <div class="stu-row">
                            <div>
                                <div class="stu-name">${slip.student?.name || 'Student'} (${slip.student?.admission_no || ''})</div>
                                ${fatherName ? `<div>Father's Name: <strong>${fatherName}</strong></div>` : ''}
                                <div>Class: ${clsName}${secName}</div>
                                ${shortAddr ? `<div>Address: ${shortAddr}</div>` : ''}
                            </div>
                            <span class="month-pill">${slip.target_month?.label || month}</span>
                        </div>
                        <table>
                            <thead>
                                <tr>
                                    <th>Fee Head</th>
                                    <th style="text-align:right;">Fee</th>
                                    <th style="text-align:right;">Paid</th>
                                    <th style="text-align:right;">Due</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${Number(slip.pre_dues || 0) > 0 ? `<tr class="pre-dues"><td colspan="3"><strong>Pre Dues (Previous Months)</strong></td><td style="text-align:right;color:#dc2626;font-weight:700;">₹${slip.pre_dues}</td></tr>` : ''}
                                ${feeRows}
                                ${Number(slip.advance_paid || 0) > 0 ? `<tr class="adv-paid"><td colspan="3"><strong>Advance Paid Credit</strong></td><td style="text-align:right;color:#15803d;font-weight:700;">-₹${slip.advance_paid}</td></tr>` : ''}
                            </tbody>
                            <tfoot>
                                <tr class="net-row">
                                    <th colspan="3">Net Payable</th>
                                    <th style="text-align:right;color:#dc2626;">₹${slip.net_payable ?? 0}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                `;
            }).join('');

            const win = window.open('', '_blank', 'width=950,height=750');
            if (!win) return;
            win.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Demand Slips - ${month}</title>
                    <style>
                        @page { size: A4; margin: 10mm; }
                        body { font-family: Arial, sans-serif; font-size: 12px; color: #111; margin: 0; padding: 0; }
                        .grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 12px; }
                        .slip-card { border: 1px solid #cbd5e1; border-radius: 8px; padding: 10px; background: #fff; break-inside: avoid; page-break-inside: avoid; }
                        .hdr { display: flex; align-items: center; justify-content: space-between; gap: 8px; background: #f8fafc; border-bottom: 2px solid #0ea5e9; padding: 6px 8px; border-radius: 4px; margin-bottom: 8px; }
                        .hdr-logo { width: 64px; text-align: center; }
                        .hdr-logo img { max-width: 60px; max-height: 60px; object-fit: contain; }
                        .hdr-center { flex: 1; text-align: center; }
                        .school-name { font-weight: 700; font-size: 14px; text-transform: uppercase; }
                        .tagline { font-size: 10px; color: #64748b; font-style: italic; }
                        .school-meta { font-size: 10px; color: #475569; }
                        .session { font-size: 10.5px; color: #334155; font-weight: 600; }
                        .badge-title { display: inline-block; margin-top: 3px; padding: 1px 8px; font-size: 10px; font-weight: 700; color: #0369a1; background: #e0f2fe; border: 1px solid #7dd3fc; border-radius: 4px; }
                        .stu-row { display: flex; justify-content: space-between; align-items: flex-start; border-bottom: 1px solid #e2e8f0; padding-bottom: 6px; margin-bottom: 6px; font-size: 11px; line-height: 1.4; }
                        .stu-name { font-weight: 700; font-size: 12px; }
                        .month-pill { background: #e0f2fe; color: #0284c7; padding: 2px 7px; border-radius: 4px; font-size: 10.5px; font-weight: 600; white-space: nowrap; }
                        table { width: 100%; border-collapse: collapse; font-size: 11px; }
                        th, td { border: 1px solid #e2e8f0; padding: 4px 6px; text-align: left; }
                        thead th { background: #f1f5f9; }
                        .pre-dues { background: #fef9c3; }
                        .adv-paid { background: #dcfce7; }
                        .net-row th { background: #f8fafc; font-size: 12px; }
                    </style>
                </head>
                <body>
                    <div class="grid">${cardsHtml}</div>
                    <script>window.onload = function(){ window.print(); };</script>
                </body>
                </html>
            `);
            win.document.close();
        };

        return (
            <div className="erp-section-card">
                <div className="d-flex justify-content-between align-items-center mb-3 d-print-none">
                    <div>
                        <h6 className="fw-bold mb-0">Demand Slips — {month} ({slips.length})</h6>
                        <div className="text-muted small">Preview only (no database insert)</div>
                    </div>
                    <div className="d-flex gap-2">
                        <button type="button" onClick={() => setSlips(null)} className="btn btn-erp-outline btn-sm">Back</button>
                        <button type="button" onClick={handlePrintSlips} className="btn btn-erp-cyan btn-sm"><Printer size={14} /> Print</button>
                    </div>
                </div>
                <div className="row g-3">
                    {slips.map((slip, idx) => {
                        const fatherName = slip.student?.family?.father_name || slip.student?.father_name || '';
                        const rawAddr = slip.student?.family?.address || slip.student?.address || '';
                        const shortAddr = rawAddr.length > 55 ? `${rawAddr.slice(0, 55).trim()}...` : rawAddr;
                        return (
                        <div key={idx} className="col-md-6">
                            <div className="border rounded-3 p-3 bg-white">
                                <div className="d-flex align-items-center justify-content-between gap-2 border-bottom pb-2 mb-2 bg-light rounded-2 px-2 py-2">
                                    <div style={{ width: 92 }} className="text-start">
                                        {meta?.left_logo && <img src={meta.left_logo} alt="School Logo" style={{ maxWidth: 88, maxHeight: 88, objectFit: 'contain' }} />}
                                    </div>
                                    <div className="text-center flex-grow-1">
                                        <div className="fw-bold text-dark text-uppercase" style={{ fontSize: '15px' }}>{meta?.school_name || 'School'}</div>
                                        {meta?.affiliated_code && <div className="text-dark fw-semibold" style={{ fontSize: '10.5px' }}>Affiliated Code: {meta.affiliated_code}</div>}
                                        {meta?.tagline && <div className="text-muted fst-italic" style={{ fontSize: '10.5px' }}>{meta.tagline}</div>}
                                        {(meta?.address || meta?.phone) && (
                                            <div className="text-muted" style={{ fontSize: '10.5px' }}>
                                                {[meta.address, meta.phone].filter(Boolean).join(' • ')}
                                            </div>
                                        )}
                                        {meta?.session_name && <div className="text-secondary fw-semibold" style={{ fontSize: '11px' }}>Session: {meta.session_name}</div>}
                                        <div className="mt-1">
                                            <span className="badge bg-info-subtle text-primary border border-info-subtle px-2 py-1" style={{ fontSize: '10.5px' }}>DEMAND SLIP</span>
                                        </div>
                                    </div>
                                    <div style={{ width: 92 }} className="text-end">
                                        {meta?.right_logo && <img src={meta.right_logo} alt="Right Logo" style={{ maxWidth: 88, maxHeight: 88, objectFit: 'contain' }} />}
                                    </div>
                                </div>
                                <div className="d-flex justify-content-between align-items-start border-bottom pb-2 mb-2">
                                    <div>
                                        <div className="fw-bold text-dark">{slip.student?.name || 'Student'} ({slip.student?.admission_no})</div>
                                        {fatherName && <div className="small text-muted">Father's Name: <strong className="text-dark">{fatherName}</strong></div>}
                                        <div className="small text-muted">
                                            Class: {(slip.student?.current_academic?.school_class?.name || '—').replace(/^class\s+/i, '')} {slip.student?.current_academic?.section?.name ? `- ${slip.student.current_academic.section.name}` : ''}
                                        </div>
                                        {shortAddr && <div className="small text-muted">Address: {shortAddr}</div>}
                                    </div>
                                    <span className="badge bg-info-subtle text-info">{slip.target_month?.label || month}</span>
                                </div>

                                <table className="table table-sm table-bordered mb-2" style={{ fontSize: '12px' }}>
                                    <thead className="table-light">
                                        <tr>
                                            <th>Fee Head</th>
                                            <th className="text-end">Fee</th>
                                            <th className="text-end">Paid</th>
                                            <th className="text-end">Due</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {Number(slip.pre_dues || 0) > 0 && (
                                            <tr className="table-warning">
                                                <td className="fw-bold" colSpan={3}>Pre Dues (Previous Months)</td>
                                                <td className="text-end fw-bold text-danger">₹{slip.pre_dues}</td>
                                            </tr>
                                        )}
                                        {(slip.target_month?.fee_items || []).length === 0 ? (
                                            <tr><td colSpan={4} className="text-center text-muted">No fee heads for this month</td></tr>
                                        ) : (
                                            (slip.target_month?.fee_items || []).map((row, i) => (
                                                <tr key={i}>
                                                    <td>{row.type_name}</td>
                                                    <td className="text-end">₹{row.amount}</td>
                                                    <td className="text-end text-success">₹{row.paid}</td>
                                                    <td className="text-end fw-semibold">₹{row.due}</td>
                                                </tr>
                                            ))
                                        )}
                                        {Number(slip.advance_paid || 0) > 0 && (
                                            <tr className="table-success">
                                                <td className="fw-bold" colSpan={3}>Advance Paid Credit</td>
                                                <td className="text-end fw-bold text-success">-₹{slip.advance_paid}</td>
                                            </tr>
                                        )}
                                    </tbody>
                                    <tfoot>
                                        <tr className="table-light">
                                            <th colSpan={3}>Net Payable</th>
                                            <th className="text-end text-danger">₹{slip.net_payable ?? 0}</th>
                                        </tr>
                                    </tfoot>
                                </table>
                            </div>
                        </div>
                        );
                    })}
                </div>
            </div>
        );
    }

    return (
        <div className="erp-section-card">
            <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Fee Demand Slip</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Select Month, Class &amp; Students to print Demand Slip (Pre Dues + Current Month - Paid)</div>
                </div>
                <div className="d-flex flex-wrap gap-2">
                    <input type="month" className="form-control form-control-sm" style={{ width: '160px' }} value={month} onChange={(e) => setMonth(e.target.value)} />
                    <select className="form-select form-select-sm" value={classId} onChange={(e) => { setClassId(e.target.value); setSectionId(''); }}>
                        <option value="">-- Class --</option>
                        {classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                    </select>
                    <select className="form-select form-select-sm" value={sectionId} onChange={(e) => setSectionId(e.target.value)}>
                        <option value="">-- Section --</option>
                        {sections.filter((s) => String(s.class_id) === String(classId)).map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                    </select>
                    <button type="button" onClick={loadStudents} className="btn btn-erp-cyan btn-sm" disabled={!classId}>Load</button>
                </div>
            </div>

            {students.length > 0 && (
                <>
                    <div className="mb-3">
                        <button type="button" onClick={generateSlips} disabled={selected.length === 0 || loading} className="btn btn-erp-cyan btn-sm">
                            <Printer size={14} /> {loading ? 'Generating...' : `Preview & Print Demand Slip (${selected.length})`}
                        </button>
                    </div>
                    <table className="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th style={{ width: '40px' }}>
                                    <input type="checkbox" onChange={(e) => setSelected(e.target.checked ? students.map((s) => s.id) : [])} />
                                </th>
                                <th>ADM NO</th>
                                <th>STUDENT</th>
                                <th>CLASS</th>
                            </tr>
                        </thead>
                        <tbody>
                            {students.map((st) => (
                                <tr key={st.id}>
                                    <td>
                                        <input
                                            type="checkbox"
                                            checked={selected.includes(st.id)}
                                            onChange={() => setSelected((p) => (p.includes(st.id) ? p.filter((x) => x !== st.id) : [...p, st.id]))}
                                        />
                                    </td>
                                    <td className="fw-bold">{st.admission_no}</td>
                                    <td>{st.name}</td>
                                    <td>{st.current_academic?.school_class?.name} - {st.current_academic?.section?.name}</td>
                                </tr>
                            ))}
                        </tbody>
                    </table>
                </>
            )}
        </div>
    );
}
