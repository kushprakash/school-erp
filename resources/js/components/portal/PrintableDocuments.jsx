import React from 'react';
import { Printer, X, Award, Receipt } from 'lucide-react';

export function PrintableReceiptModal({ data, currency = '₹', onClose }) {
    if (!data) return null;
    const { meta = {}, receipt = {} } = data;

    return (
        <div className="portal-modal-backdrop" role="dialog" aria-modal="true">
            <div className="portal-modal-sheet bg-white rounded-4 shadow-lg overflow-hidden" style={{ maxWidth: 720, width: '95%' }}>
                <div className="d-flex justify-content-between align-items-center px-4 py-3 border-bottom bg-light no-print">
                    <div className="d-flex align-items-center gap-2 fw-bold text-dark">
                        <Receipt size={18} className="text-primary" /> Official Fee Receipt
                    </div>
                    <div className="d-flex align-items-center gap-2">
                        <button type="button" onClick={() => window.print()} className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1">
                            <Printer size={14} /> Print / Save PDF
                        </button>
                        <button type="button" onClick={onClose} className="btn btn-sm btn-outline-secondary">
                            <X size={15} />
                        </button>
                    </div>
                </div>

                <div className="p-4 p-md-5 printable-area">
                    <div className="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div className="d-flex align-items-center gap-3">
                            {meta.logo && <img src={meta.logo} alt={meta.school_name} style={{ height: 54, objectFit: 'contain' }} />}
                            <div>
                                <h4 className="fw-bold text-dark mb-0">{meta.school_name}</h4>
                                {meta.tagline && <div className="small text-muted">{meta.tagline}</div>}
                                <div className="small text-secondary">{meta.address} {meta.phone ? `• ${meta.phone}` : ''}</div>
                            </div>
                        </div>
                        <div className="text-end">
                            <div className="badge bg-success-subtle text-success px-3 py-1 mb-1">FEE RECEIPT</div>
                            <div className="fw-bold text-dark small">{receipt.receipt_no}</div>
                            <div className="text-muted" style={{ fontSize: 11.5 }}>{receipt.payment_date}</div>
                        </div>
                    </div>

                    <div className="row g-2 small mb-4 bg-light p-3 rounded-3">
                        <div className="col-sm-6"><strong>Student:</strong> {receipt.student?.name}</div>
                        <div className="col-sm-6"><strong>Admission No:</strong> {receipt.student?.admission_no}</div>
                        <div className="col-sm-6"><strong>Class / Section:</strong> {receipt.student?.class_name} {receipt.student?.section_name ? `(${receipt.student.section_name})` : ''}</div>
                        <div className="col-sm-6"><strong>Father&apos;s Name:</strong> {receipt.student?.father_name || '-'}</div>
                        <div className="col-sm-6"><strong>Session:</strong> {meta.session_name || '-'}</div>
                        <div className="col-sm-6"><strong>Payment Mode:</strong> {receipt.payment_mode}</div>
                    </div>

                    <table className="table table-bordered table-sm align-middle small mb-4">
                        <thead className="table-light">
                            <tr>
                                <th>#</th>
                                <th>Fee Component</th>
                                <th>Month / Period</th>
                                <th className="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            {(receipt.items || []).length > 0 ? (
                                receipt.items.map((item, idx) => (
                                    <tr key={idx}>
                                        <td>{idx + 1}</td>
                                        <td className="fw-medium">{item.fee_type}</td>
                                        <td>{item.month}</td>
                                        <td className="text-end fw-semibold">{currency}{Number(item.amount || 0).toLocaleString('en-IN')}</td>
                                    </tr>
                                ))
                            ) : (
                                <tr>
                                    <td>1</td>
                                    <td>Tuition / Consolidated Fee Payment</td>
                                    <td>-</td>
                                    <td className="text-end fw-semibold">{currency}{Number(receipt.total_amount || 0).toLocaleString('en-IN')}</td>
                                </tr>
                            )}
                        </tbody>
                        <tfoot>
                            <tr className="table-light">
                                <th colSpan={3} className="text-end">Total Paid</th>
                                <th className="text-end text-success fs-6">{currency}{Number(receipt.total_amount || 0).toLocaleString('en-IN')}</th>
                            </tr>
                        </tfoot>
                    </table>

                    {receipt.remarks && (
                        <div className="small text-secondary mb-3"><strong>Remarks:</strong> {receipt.remarks}</div>
                    )}

                    <div className="text-center text-muted small border-top pt-3 mt-4">
                        {meta.footer_note || 'Computer-generated fee receipt.'}
                    </div>
                </div>
            </div>
        </div>
    );
}

export function PrintableReportCardModal({ data, onClose }) {
    if (!data) return null;
    const { meta = {}, report_card: rc = {} } = data;
    const student = rc.student || {};
    const exam = rc.exam || {};

    return (
        <div className="portal-modal-backdrop" role="dialog" aria-modal="true">
            <div className="portal-modal-sheet bg-white rounded-4 shadow-lg overflow-hidden" style={{ maxWidth: 820, width: '96%', maxHeight: '92vh', overflowY: 'auto' }}>
                <div className="d-flex justify-content-between align-items-center px-4 py-3 border-bottom bg-light no-print sticky-top">
                    <div className="d-flex align-items-center gap-2 fw-bold text-dark">
                        <Award size={18} className="text-primary" /> Academic Report Card — {exam.exam_name}
                    </div>
                    <div className="d-flex align-items-center gap-2">
                        <button type="button" onClick={() => window.print()} className="btn btn-sm btn-primary d-inline-flex align-items-center gap-1">
                            <Printer size={14} /> Print / Download PDF
                        </button>
                        <button type="button" onClick={onClose} className="btn btn-sm btn-outline-secondary">
                            <X size={15} />
                        </button>
                    </div>
                </div>

                <div className="p-4 p-md-5 printable-area">
                    <div className="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                        <div className="d-flex align-items-center gap-3">
                            {meta.logo && <img src={meta.logo} alt={meta.school_name} style={{ height: 58, objectFit: 'contain' }} />}
                            <div>
                                <h4 className="fw-bold text-dark mb-0">{meta.school_name}</h4>
                                {meta.affiliated_code && <div className="small text-muted">Affiliation Code: {meta.affiliated_code}</div>}
                                <div className="small text-secondary">{meta.address}</div>
                            </div>
                        </div>
                        <div className="text-end">
                            <div className="badge bg-primary text-white px-3 py-1 mb-1">REPORT CARD</div>
                            <div className="fw-bold text-dark small">{exam.exam_name}</div>
                            <div className="text-muted" style={{ fontSize: 11.5 }}>Session: {meta.session_name || '-'}</div>
                        </div>
                    </div>

                    <div className="row g-2 small mb-4 bg-light p-3 rounded-3">
                        <div className="col-sm-6"><strong>Student Name:</strong> {student.name}</div>
                        <div className="col-sm-6"><strong>Admission No:</strong> {student.admission_no}</div>
                        <div className="col-sm-6"><strong>Class / Section:</strong> {student.class_name} {student.section_name ? `(${student.section_name})` : ''}</div>
                        <div className="col-sm-6"><strong>Roll No:</strong> {student.roll_no || '-'}</div>
                        <div className="col-sm-6"><strong>Father&apos;s Name:</strong> {student.parent?.father_name || '-'}</div>
                        <div className="col-sm-6"><strong>Mother&apos;s Name:</strong> {student.parent?.mother_name || '-'}</div>
                    </div>

                    <table className="table table-bordered align-middle small mb-4">
                        <thead className="table-light">
                            <tr>
                                <th>Subject</th>
                                <th className="text-center">Max Marks</th>
                                <th className="text-center">Passing Marks</th>
                                <th className="text-center">Marks Obtained</th>
                                <th className="text-center">Percentage</th>
                                <th className="text-center">Grade</th>
                            </tr>
                        </thead>
                        <tbody>
                            {(exam.subjects || []).map((sub, i) => (
                                <tr key={i}>
                                    <td className="fw-semibold">{sub.subject_name}</td>
                                    <td className="text-center">{sub.max_marks}</td>
                                    <td className="text-center">{sub.passing_marks}</td>
                                    <td className="text-center fw-bold">{sub.marks_obtained}</td>
                                    <td className="text-center">{sub.percentage}%</td>
                                    <td className="text-center"><span className="badge bg-primary-subtle text-primary">{sub.grade}</span></td>
                                </tr>
                            ))}
                        </tbody>
                        <tfoot className="table-light">
                            <tr>
                                <th>Grand Total</th>
                                <th className="text-center">{exam.total_max}</th>
                                <th className="text-center">-</th>
                                <th className="text-center text-primary">{exam.total_obtained}</th>
                                <th className="text-center text-primary">{exam.percentage}%</th>
                                <th className="text-center">{exam.grade}</th>
                            </tr>
                        </tfoot>
                    </table>

                    <div className="row g-3 mb-4">
                        <div className="col-md-3 col-6">
                            <div className="border rounded-3 p-2 text-center">
                                <div className="text-muted" style={{ fontSize: 11 }}>Result Status</div>
                                <div className="fw-bold text-uppercase text-success">{exam.status}</div>
                            </div>
                        </div>
                        <div className="col-md-3 col-6">
                            <div className="border rounded-3 p-2 text-center">
                                <div className="text-muted" style={{ fontSize: 11 }}>Class Rank</div>
                                <div className="fw-bold text-dark">{exam.class_rank ? `#${exam.class_rank}` : '-'}</div>
                            </div>
                        </div>
                        <div className="col-md-3 col-6">
                            <div className="border rounded-3 p-2 text-center">
                                <div className="text-muted" style={{ fontSize: 11 }}>School Rank</div>
                                <div className="fw-bold text-dark">{exam.school_rank ? `#${exam.school_rank}` : '-'}</div>
                            </div>
                        </div>
                        <div className="col-md-3 col-6">
                            <div className="border rounded-3 p-2 text-center">
                                <div className="text-muted" style={{ fontSize: 11 }}>Issue Date</div>
                                <div className="fw-bold text-dark">{rc.issue_date}</div>
                            </div>
                        </div>
                    </div>

                    {rc.teacher_remarks && (
                        <div className="border rounded-3 p-3 small mb-4 bg-light-subtle">
                            <strong>Teacher Remarks:</strong> {rc.teacher_remarks}
                        </div>
                    )}

                    <div className="d-flex justify-content-between pt-4 mt-4 border-top small text-muted">
                        <span>Class Teacher Signature</span>
                        <span>Principal Signature</span>
                    </div>
                </div>
            </div>
        </div>
    );
}

