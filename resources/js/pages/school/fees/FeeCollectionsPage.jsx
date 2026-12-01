import React, { useEffect, useState } from 'react';
import { ChevronDown, ChevronUp, IndianRupee, Printer, Search } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function FeeCollectionsPage() {
    const [recentItems, setRecentItems] = useState([]);
    const [branch, setBranch] = useState(null);
    const [meta, setMeta] = useState(null);
    const [students, setStudents] = useState([]);
    const [totalCollected, setTotalCollected] = useState(0);
    const [studentId, setStudentId] = useState('');
    const [admissionSearch, setAdmissionSearch] = useState('');
    const [ledger, setLedger] = useState(null);
    const [expandedMonths, setExpandedMonths] = useState({});
    const [checkedItems, setCheckedItems] = useState({});
    const [payAmounts, setPayAmounts] = useState({});
    const [checkedMonths, setCheckedMonths] = useState({});
    const [monthPayAmounts, setMonthPayAmounts] = useState({});
    const [selectedMonthsCustomAmount, setSelectedMonthsCustomAmount] = useState('');
    const [showAllMonths, setShowAllMonths] = useState(false);
    const [paymentMode, setPaymentMode] = useState('Cash');
    const [paymentDate, setPaymentDate] = useState(new Date().toISOString().slice(0, 10));
    const [remarks, setRemarks] = useState('');
    const [paying, setPaying] = useState(false);
    const [feedback, setFeedback] = useState(null);
    const [printReceipt, setPrintReceipt] = useState(null);
    const [printFormat, setPrintFormat] = useState('a4');

    const loadCollections = async (sid = '') => {
        const url = sid ? `/api/school/fees/collections?student_id=${sid}` : '/api/school/fees/collections';
        const res = await apiRequest(url);
        setRecentItems(res.items || []);
        setBranch(res.branch || null);
        setMeta(res.meta || null);
        setStudents(res.students || []);
        setTotalCollected(res.totalCollected || 0);
    };

    const loadLedger = async (sid) => {
        if (!sid) {
            setLedger(null);
            return;
        }
        const res = await apiRequest(`/api/school/fees/collections/student-due/${sid}`);
        setLedger(res);
        // Auto-tick all unpaid fee types and initialize payable amounts to each item's due
        const defaults = {};
        const amounts = {};
        const mChecks = {};
        const mAmounts = {};
        (res.months || []).forEach((m) => {
            if (m.total_due > 0) {
                mAmounts[m.key] = String(m.total_due);
                if (m.is_due_now) {
                    mChecks[m.key] = true;
                }
            }
            (m.fee_items || []).forEach((fi) => {
                const k = `${m.key}:${fi.fee_type_id}`;
                if (fi.due > 0) {
                    defaults[k] = true;
                    amounts[k] = String(fi.due);
                }
            });
        });
        setCheckedItems(defaults);
        setPayAmounts(amounts);
        setCheckedMonths(mChecks);
        setMonthPayAmounts(mAmounts);
        setSelectedMonthsCustomAmount('');
    };

    useEffect(() => {
        const params = new URLSearchParams(window.location.search);
        const paramSid = params.get('student_id');
        if (paramSid) {
            setStudentId(paramSid);
            loadLedger(paramSid);
            loadCollections(paramSid);
        } else {
            loadCollections();
        }
    }, []);

    const handleStudentChange = (sid) => {
        setStudentId(sid);
        setExpandedMonths({});
        setFeedback(null);
        loadLedger(sid);
        loadCollections(sid);
    };

    const handleAdmissionSearch = (e) => {
        e.preventDefault();
        const q = admissionSearch.trim().toLowerCase();
        if (!q) {
            handleStudentChange('');
            return;
        }
        const exact = students.find(
            (s) => String(s.admission_no || '').toLowerCase() === q || String(s.id) === q
        );
        const partial = exact || students.find(
            (s) =>
                String(s.admission_no || '').toLowerCase().includes(q) ||
                String(s.name || '').toLowerCase().includes(q)
        );
        if (partial) {
            handleStudentChange(String(partial.id));
        } else {
            setFeedback({ type: 'warning', text: `No active student found matching "${admissionSearch.trim()}".` });
        }
    };

    const toggleExpand = (monthKey) => {
        setExpandedMonths((prev) => ({ ...prev, [monthKey]: !prev[monthKey] }));
    };

    const toggleCheck = (monthKey, feeTypeId) => {
        const k = `${monthKey}:${feeTypeId}`;
        setCheckedItems((prev) => ({ ...prev, [k]: !prev[k] }));
    };

    const getPayAmount = (monthKey, fi) => {
        const k = `${monthKey}:${fi.fee_type_id}`;
        const val = parseFloat(payAmounts[k]);
        if (Number.isNaN(val)) return Number(fi.due || 0);
        return Math.min(Math.max(val, 0), Number(fi.due || 0));
    };

    const setPayAmount = (monthKey, feeTypeId, value) => {
        const k = `${monthKey}:${feeTypeId}`;
        setPayAmounts((prev) => ({ ...prev, [k]: value }));
    };

    const getMonthSelectedTotal = (m) => {
        return (m.fee_items || []).reduce((sum, fi) => {
            const k = `${m.key}:${fi.fee_type_id}`;
            return checkedItems[k] && fi.due > 0 ? sum + getPayAmount(m.key, fi) : sum;
        }, 0);
    };

    const executePayment = async (itemsToPay, label) => {
        if (!studentId || itemsToPay.length === 0) return;
        const total = itemsToPay.reduce((s, it) => s + Number(it.amount), 0);
        if (total <= 0) return;

        setPaying(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/fees/collections', {
                method: 'POST',
                body: JSON.stringify({
                    student_id: Number(studentId),
                    total_amount: total,
                    payment_mode: paymentMode,
                    payment_date: paymentDate,
                    remarks: remarks || label,
                    items: itemsToPay,
                }),
            });
            setFeedback({ type: 'success', text: `${res.message} (Receipt: ${res.item?.receipt_no} • ₹${total})` });
            await Promise.all([loadCollections(studentId), loadLedger(studentId)]);
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setPaying(false);
        }
    };

    const allocateMonthItems = (m, targetAmount) => {
        let remaining = Number(targetAmount || 0);
        const items = [];
        for (const fi of m.fee_items || []) {
            if (fi.due <= 0) continue;
            if (remaining <= 0) break;
            const payForThis = Math.min(remaining, Number(fi.due));
            if (payForThis > 0) {
                items.push({
                    fee_type_id: fi.fee_type_id,
                    month: m.month_num,
                    year: m.year,
                    amount: Number(payForThis.toFixed(2)),
                });
                remaining = Number((remaining - payForThis).toFixed(2));
            }
        }
        return items;
    };

    const getMonthInputAmount = (m) => {
        const raw = parseFloat(monthPayAmounts[m.key]);
        if (Number.isNaN(raw)) return Number(m.total_due || 0);
        return Math.min(Math.max(raw, 0), Number(m.total_due || 0));
    };

    // Option 1: Pay month (sequentially allocates entered amount across fee types; part-pays last if needed)
    const handlePayMonth = (m) => {
        const target = getMonthInputAmount(m);
        if (target <= 0) return;
        executePayment(allocateMonthItems(m, target), `Month Payment: ${m.label}`);
    };

    // Pay all checked months from bottom bar (supports custom bottom amount with sequential allocation)
    const handlePaySelectedMonths = (visibleMonths, selectedMonthsTotal) => {
        if (!ledger) return;
        const checkedList = visibleMonths.filter((m) => m.total_due > 0 && checkedMonths[m.key]);
        if (checkedList.length === 0) return;

        const rawBottom = parseFloat(selectedMonthsCustomAmount);
        let remainingTotal = selectedMonthsCustomAmount !== '' && !Number.isNaN(rawBottom)
            ? Math.min(Math.max(rawBottom, 0), selectedMonthsTotal)
            : selectedMonthsTotal;
        if (remainingTotal <= 0) return;

        const items = [];
        for (const m of checkedList) {
            if (remainingTotal <= 0) break;
            const monthCap = getMonthInputAmount(m);
            const allocateForMonth = Math.min(remainingTotal, monthCap);
            if (allocateForMonth > 0) {
                items.push(...allocateMonthItems(m, allocateForMonth));
                remainingTotal = Number((remainingTotal - allocateForMonth).toFixed(2));
            }
        }
        executePayment(items, `Selected Months (${checkedList.length})`);
    };

    // Option 2: Pay single fee type in a month (supports part pay)
    const handlePaySingleFeeType = (m, fi) => {
        const amt = getPayAmount(m.key, fi);
        if (amt <= 0) return;
        executePayment(
            [{ fee_type_id: fi.fee_type_id, month: m.month_num, year: m.year, amount: amt }],
            `${fi.type_name} (${m.label})`
        );
    };

    // Option 3: Part pay ticked fee types in a month
    const handlePartPayMonth = (m) => {
        const items = (m.fee_items || [])
            .filter((fi) => checkedItems[`${m.key}:${fi.fee_type_id}`] && fi.due > 0)
            .map((fi) => ({ fee_type_id: fi.fee_type_id, month: m.month_num, year: m.year, amount: getPayAmount(m.key, fi) }))
            .filter((it) => it.amount > 0);
        executePayment(items, `Part Pay: ${m.label}`);
    };

    // Option 4: Pay all due up to current month
    const handlePayAllCurrentDue = () => {
        if (!ledger) return;
        const items = [];
        (ledger.months || []).forEach((m) => {
            if (m.is_due_now) {
                (m.fee_items || []).forEach((fi) => {
                    if (fi.due > 0) {
                        items.push({ fee_type_id: fi.fee_type_id, month: m.month_num, year: m.year, amount: fi.due });
                    }
                });
            }
        });
        executePayment(items, 'Total Due Up To Current Month');
    };

    return (
        <div className="d-flex flex-column gap-3">
            <div className="erp-section-card">
                <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
                    <div>
                        <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>Fee Collection Counter</h6>
                        <div className="text-muted small">Total Collected: <strong className="text-success">₹{totalCollected.toLocaleString('en-IN')}</strong></div>
                    </div>
                    <div className="d-flex flex-wrap gap-2 align-items-center">
                        <form onSubmit={handleAdmissionSearch} className="input-group input-group-sm" style={{ width: '210px' }}>
                            <input
                                type="text"
                                className="form-control"
                                placeholder="Admission No / ID..."
                                value={admissionSearch}
                                onChange={(e) => setAdmissionSearch(e.target.value)}
                            />
                            <button type="submit" className="btn btn-primary" title="Search Student">
                                <Search size={13} />
                            </button>
                        </form>
                        <select className="form-select form-select-sm" style={{ width: '240px' }} value={studentId} onChange={(e) => handleStudentChange(e.target.value)}>
                            <option value="">-- Select Student --</option>
                            {students.map((s) => (
                                <option key={s.id} value={s.id}>{s.admission_no} - {s.name} ({s.current_academic?.school_class?.name || '-'})</option>
                            ))}
                        </select>
                        <select className="form-select form-select-sm" style={{ width: '130px' }} value={paymentMode} onChange={(e) => setPaymentMode(e.target.value)}>
                            <option value="Cash">Cash</option>
                            <option value="UPI">UPI</option>
                            <option value="Card">Card</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                        <input type="date" className="form-control form-control-sm" style={{ width: '150px' }} value={paymentDate} onChange={(e) => setPaymentDate(e.target.value)} />
                        <input type="text" className="form-control form-control-sm" style={{ width: '160px' }} placeholder="Remarks..." value={remarks} onChange={(e) => setRemarks(e.target.value)} />
                    </div>
                </div>

                {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}

                {ledger && (() => {
                    const allMonths = ledger.months || [];
                    const visibleMonths = showAllMonths ? allMonths : allMonths.filter((m) => m.is_due_now);
                    const visibleTotals = visibleMonths.reduce(
                        (acc, m) => ({
                            fee: acc.fee + Number(m.total_fee || 0),
                            paid: acc.paid + Number(m.total_paid || 0),
                            due: acc.due + Number(m.total_due || 0),
                        }),
                        { fee: 0, paid: 0, due: 0 }
                    );
                    const allTotals = allMonths.reduce(
                        (acc, m) => ({
                            fee: acc.fee + Number(m.total_fee || 0),
                            paid: acc.paid + Number(m.total_paid || 0),
                            due: acc.due + Number(m.total_due || 0),
                        }),
                        { fee: 0, paid: 0, due: 0 }
                    );
                    const unpaidVisibleMonths = visibleMonths.filter((m) => m.total_due > 0);
                    const allVisibleMonthsChecked =
                        unpaidVisibleMonths.length > 0 && unpaidVisibleMonths.every((m) => Boolean(checkedMonths[m.key]));
                    const selectedMonthsTotal = unpaidVisibleMonths.reduce(
                        (sum, m) => (checkedMonths[m.key] ? sum + getMonthInputAmount(m) : sum),
                        0
                    );
                    const toggleAllVisibleMonths = () => {
                        setSelectedMonthsCustomAmount('');
                        setCheckedMonths((prev) => {
                            const next = { ...prev };
                            unpaidVisibleMonths.forEach((m) => {
                                next[m.key] = !allVisibleMonthsChecked;
                            });
                            return next;
                        });
                    };

                    return (
                    <>
                        <div className="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <div className="small text-muted fw-semibold">
                                {showAllMonths
                                    ? `Showing All Session Months (${visibleMonths.length})`
                                    : `Showing Admission to Current Month (${visibleMonths.length})`}
                            </div>
                            <div className="btn-group btn-group-sm" role="group">
                                <button
                                    type="button"
                                    className={`btn ${!showAllMonths ? 'btn-primary' : 'btn-outline-secondary'}`}
                                    onClick={() => setShowAllMonths(false)}
                                >
                                    Up to Current
                                </button>
                                <button
                                    type="button"
                                    className={`btn ${showAllMonths ? 'btn-primary' : 'btn-outline-secondary'}`}
                                    onClick={() => setShowAllMonths(true)}
                                >
                                    All ({allMonths.length})
                                </button>
                            </div>
                        </div>

                        <div className="table-responsive">
                            <table className="table table-modern align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style={{ width: '36px' }} className="text-center">
                                            <input
                                                type="checkbox"
                                                className="form-check-input"
                                                disabled={unpaidVisibleMonths.length === 0}
                                                checked={allVisibleMonthsChecked}
                                                onChange={toggleAllVisibleMonths}
                                                title="Check/Uncheck All Months"
                                            />
                                        </th>
                                        <th>MONTH</th>
                                        <th className="text-end">TOTAL FEE</th>
                                        <th className="text-end">TOTAL PAID</th>
                                        <th className="text-end">TOTAL DUES</th>
                                        <th className="text-end">ACTION</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {visibleMonths.map((m) => {
                                        const isExpanded = Boolean(expandedMonths[m.key]);
                                        const selectedTotal = getMonthSelectedTotal(m);
                                        return (
                                            <React.Fragment key={m.key}>
                                                <tr>
                                                    <td className="text-center">
                                                        <input
                                                            type="checkbox"
                                                            className="form-check-input"
                                                            disabled={m.total_due <= 0}
                                                            checked={Boolean(checkedMonths[m.key])}
                                                            onChange={() => {
                                                                setSelectedMonthsCustomAmount('');
                                                                setCheckedMonths((prev) => ({ ...prev, [m.key]: !prev[m.key] }));
                                                            }}
                                                        />
                                                    </td>
                                                    <td className="fw-bold">
                                                        {m.label}
                                                        {!m.is_due_now && <span className="badge bg-light text-muted border ms-2" style={{ fontSize: '10px' }}>Upcoming</span>}
                                                    </td>
                                                    <td className="text-end">₹{m.total_fee}</td>
                                                    <td className="text-end text-success fw-semibold">₹{m.total_paid}</td>
                                                    <td className="text-end text-danger fw-bold">₹{m.total_due}</td>
                                                    <td className="text-end">
                                                        <div className="d-inline-flex align-items-center gap-1">
                                                            {m.total_due > 0 ? (
                                                                <>
                                                                    <input
                                                                        type="number"
                                                                        step="0.01"
                                                                        min="0.01"
                                                                        max={m.total_due}
                                                                        className="form-control form-control-sm text-end"
                                                                        style={{ width: '95px' }}
                                                                        value={monthPayAmounts[m.key] ?? m.total_due}
                                                                        onChange={(e) => setMonthPayAmounts((prev) => ({ ...prev, [m.key]: e.target.value }))}
                                                                    />
                                                                    <button
                                                                        type="button"
                                                                        disabled={paying}
                                                                        onClick={() => handlePayMonth(m)}
                                                                        className="btn btn-erp-cyan btn-sm"
                                                                    >
                                                                        <IndianRupee size={12} /> Pay Now
                                                                    </button>
                                                                </>
                                                            ) : (
                                                                <span className="badge bg-success-subtle text-success">Paid</span>
                                                            )}
                                                            <button
                                                                type="button"
                                                                onClick={() => toggleExpand(m.key)}
                                                                className="btn btn-sm btn-light border"
                                                                title="Show Fee Types"
                                                            >
                                                                {isExpanded ? <ChevronUp size={14} /> : <ChevronDown size={14} />}
                                                            </button>
                                                        </div>
                                                    </td>
                                                </tr>

                                                {isExpanded && (
                                                    <tr>
                                                        <td colSpan={6} className="bg-light p-3">
                                                            <table className="table table-sm table-bordered bg-white mb-2">
                                                                <thead>
                                                                    <tr>
                                                                        <th style={{ width: '36px' }}>Tick</th>
                                                                        <th>Fee Type</th>
                                                                        <th className="text-end">Fee</th>
                                                                        <th className="text-end">Paid</th>
                                                                        <th className="text-end">Due</th>
                                                                        <th className="text-end" style={{ width: '120px' }}>Pay Amt (₹)</th>
                                                                        <th className="text-end">Action</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    {(m.fee_items || []).length === 0 ? (
                                                                        <tr><td colSpan={7} className="text-center text-muted">No fee types configured for this month.</td></tr>
                                                                    ) : (
                                                                        (m.fee_items || []).map((fi) => {
                                                                            const k = `${m.key}:${fi.fee_type_id}`;
                                                                            const isPartPaid = fi.paid > 0 && fi.due > 0;
                                                                            return (
                                                                            <tr key={fi.fee_type_id}>
                                                                                <td className="text-center">
                                                                                    <input
                                                                                        type="checkbox"
                                                                                        className="form-check-input"
                                                                                        disabled={fi.due <= 0}
                                                                                        checked={Boolean(checkedItems[k])}
                                                                                        onChange={() => toggleCheck(m.key, fi.fee_type_id)}
                                                                                    />
                                                                                </td>
                                                                                <td className="fw-semibold">
                                                                                    {fi.type_name}
                                                                                    {isPartPaid && <span className="badge bg-warning-subtle text-warning border ms-2" style={{ fontSize: '10px' }}>Part Paid</span>}
                                                                                </td>
                                                                                <td className="text-end">₹{fi.amount}</td>
                                                                                <td className="text-end text-success fw-semibold">₹{fi.paid}</td>
                                                                                <td className="text-end text-danger fw-bold">₹{fi.due}</td>
                                                                                <td className="text-end">
                                                                                    {fi.due > 0 ? (
                                                                                        <input
                                                                                            type="number"
                                                                                            step="0.01"
                                                                                            min="0.01"
                                                                                            max={fi.due}
                                                                                            className="form-control form-control-sm text-end"
                                                                                            value={payAmounts[k] ?? fi.due}
                                                                                            onChange={(e) => setPayAmount(m.key, fi.fee_type_id, e.target.value)}
                                                                                        />
                                                                                    ) : '—'}
                                                                                </td>
                                                                                <td className="text-end">
                                                                                    {fi.due > 0 ? (
                                                                                        <button
                                                                                            type="button"
                                                                                            disabled={paying}
                                                                                            onClick={() => handlePaySingleFeeType(m, fi)}
                                                                                            className="btn btn-sm btn-outline-primary"
                                                                                        >
                                                                                            Pay Now
                                                                                        </button>
                                                                                    ) : (
                                                                                        <span className="badge bg-success-subtle text-success">Paid</span>
                                                                                    )}
                                                                                </td>
                                                                            </tr>
                                                                            );
                                                                        })
                                                                    )}
                                                                </tbody>
                                                            </table>
                                                            <div className="d-flex justify-content-between align-items-center">
                                                                <div className="small fw-bold text-dark">
                                                                    Selected Fee Types Total: <span className="text-primary">₹{selectedTotal.toFixed(2)}</span>
                                                                </div>
                                                                <button
                                                                    type="button"
                                                                    disabled={paying || selectedTotal <= 0}
                                                                    onClick={() => handlePartPayMonth(m)}
                                                                    className="btn btn-sm btn-erp-emerald"
                                                                >
                                                                    Part Pay Selected (₹{selectedTotal.toFixed(2)})
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                )}
                                            </React.Fragment>
                                        );
                                    })}
                                </tbody>
                                <tfoot className="table-light fw-bold">
                                    <tr>
                                        <td></td>
                                        <td>TOTAL ({visibleMonths.length} Months)</td>
                                        <td className="text-end">₹{visibleTotals.fee.toFixed(2)}</td>
                                        <td className="text-end text-success">₹{visibleTotals.paid.toFixed(2)}</td>
                                        <td className="text-end text-danger">₹{visibleTotals.due.toFixed(2)}</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>

                        <div className="mt-3 p-3 rounded-3 border bg-light d-flex flex-wrap justify-content-between align-items-center gap-3">
                            <div className="d-flex flex-wrap gap-4">
                                <div>
                                    <div className="small text-muted fw-bold">ALL SESSION MONTHS TOTAL</div>
                                    <div className="fw-bold text-dark">
                                        Fee: ₹{allTotals.fee.toLocaleString('en-IN', { minimumFractionDigits: 2 })} •{' '}
                                        <span className="text-success">Paid: ₹{allTotals.paid.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</span> •{' '}
                                        <span className="text-danger">Dues: ₹{allTotals.due.toLocaleString('en-IN', { minimumFractionDigits: 2 })}</span>
                                    </div>
                                </div>
                                <div>
                                    <div className="small text-muted fw-bold">TOTAL DUE UP TO CURRENT MONTH</div>
                                    <div className="fs-5 fw-bold text-danger">₹{Number(ledger.total_due_up_to_current || 0).toLocaleString('en-IN', { minimumFractionDigits: 2 })}</div>
                                </div>
                            </div>
                            <div className="d-flex flex-wrap align-items-center gap-2">
                                <div className="d-inline-flex align-items-center gap-2 bg-white border rounded-3 px-2 py-1">
                                    <span className="small fw-bold text-muted">Selected Months:</span>
                                    <input
                                        type="number"
                                        step="0.01"
                                        min="0.01"
                                        max={selectedMonthsTotal}
                                        className="form-control form-control-sm text-end"
                                        style={{ width: '105px' }}
                                        value={selectedMonthsCustomAmount !== '' ? selectedMonthsCustomAmount : selectedMonthsTotal.toFixed(2)}
                                        onChange={(e) => setSelectedMonthsCustomAmount(e.target.value)}
                                        disabled={selectedMonthsTotal <= 0}
                                    />
                                    <button
                                        type="button"
                                        disabled={paying || selectedMonthsTotal <= 0}
                                        onClick={() => handlePaySelectedMonths(visibleMonths, selectedMonthsTotal)}
                                        className="btn btn-sm btn-erp-emerald"
                                    >
                                        <IndianRupee size={13} /> Pay Selected
                                    </button>
                                </div>
                                <button
                                    type="button"
                                    disabled={paying || Number(ledger.total_due_up_to_current || 0) <= 0}
                                    onClick={handlePayAllCurrentDue}
                                    className="btn btn-erp-cyan"
                                >
                                    <IndianRupee size={15} /> Pay Total Due Up To Current Month (₹{ledger.total_due_up_to_current || 0})
                                </button>
                            </div>
                        </div>
                    </>
                    );
                })()}
            </div>

            {studentId && (
                <div className="erp-section-card p-0 overflow-hidden">
                    <div className="px-4 py-3 border-bottom d-flex justify-content-between align-items-center">
                        <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>
                            {ledger?.student
                                ? `Fee Receipts — ${ledger.student.name} (${ledger.student.admission_no})`
                                : 'Recent Fee Receipts'}
                        </h6>
                        <button type="button" onClick={() => window.print()} className="btn btn-erp-outline btn-sm d-print-none"><Printer size={13} /> Print</button>
                    </div>
                    <div className="table-responsive">
                        <table className="table table-modern align-middle mb-0">
                            <thead><tr><th>RECEIPT</th><th>STUDENT</th><th>MODE</th><th>DATE</th><th className="text-end">AMOUNT</th><th className="text-end">INVOICE</th></tr></thead>
                            <tbody>
                                {recentItems.length === 0 ? (
                                    <tr><td colSpan={6} className="text-center py-4 text-muted">No receipts found.</td></tr>
                                ) : recentItems.map((r) => (
                                    <tr key={r.id}>
                                        <td className="fw-bold">{r.receipt_no || `#${r.id}`}</td>
                                        <td>{r.student?.name || `Student #${r.student_id}`}</td>
                                        <td><span className="badge bg-light text-dark border">{r.payment_mode || 'Cash'}</span></td>
                                        <td>{r.payment_date ? String(r.payment_date).slice(0, 10) : '—'}</td>
                                        <td className="text-end fw-bold text-success">₹{r.total_amount}</td>
                                        <td className="text-end">
                                            <div className="d-inline-flex gap-1">
                                                <button
                                                    type="button"
                                                    className="btn btn-sm btn-outline-primary"
                                                    onClick={() => { setPrintFormat('a4'); setPrintReceipt(r); }}
                                                >
                                                    <Printer size={12} /> A4
                                                </button>
                                                <button
                                                    type="button"
                                                    className="btn btn-sm btn-outline-dark"
                                                    onClick={() => { setPrintFormat('thermal'); setPrintReceipt(r); }}
                                                >
                                                    <Printer size={12} /> Thermal
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                ))}
                            </tbody>
                        </table>
                    </div>
                </div>
            )}

            {printReceipt && (() => {
                const MONTH_NAMES = ['', 'Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
                const amountToWords = (num) => {
                    const n = Math.round((Number(num || 0) + Number.EPSILON) * 100) / 100;
                    const ones = ['', 'One', 'Two', 'Three', 'Four', 'Five', 'Six', 'Seven', 'Eight', 'Nine', 'Ten',
                        'Eleven', 'Twelve', 'Thirteen', 'Fourteen', 'Fifteen', 'Sixteen', 'Seventeen', 'Eighteen', 'Nineteen'];
                    const tens = ['', '', 'Twenty', 'Thirty', 'Forty', 'Fifty', 'Sixty', 'Seventy', 'Eighty', 'Ninety'];
                    const twoDigits = (x) => (x < 20 ? ones[x] : tens[Math.floor(x / 10)] + (x % 10 ? ' ' + ones[x % 10] : ''));
                    const convertInt = (val) => {
                        if (val === 0) return 'Zero';
                        let out = '';
                        const crore = Math.floor(val / 10000000);
                        val %= 10000000;
                        const lakh = Math.floor(val / 100000);
                        val %= 100000;
                        const thousand = Math.floor(val / 1000);
                        val %= 1000;
                        const hundred = Math.floor(val / 100);
                        val %= 100;
                        if (crore) out += convertInt(crore) + ' Crore ';
                        if (lakh) out += twoDigits(lakh) + ' Lakh ';
                        if (thousand) out += twoDigits(thousand) + ' Thousand ';
                        if (hundred) out += ones[hundred] + ' Hundred ';
                        if (val) out += twoDigits(val);
                        return out.trim();
                    };
                    const rupees = Math.floor(n);
                    const paise = Math.round((n - rupees) * 100);
                    return `Rupees ${convertInt(rupees)}${paise > 0 ? ' and ' + twoDigits(paise) + ' Paise' : ''} Only`;
                };

                const stu = printReceipt.student || ledger?.student || {};
                const stuFamily = stu.family || ledger?.student?.family || {};
                const rawClsName = stu.current_academic?.school_class?.name || ledger?.student?.current_academic?.school_class?.name || '';
                const clsName = rawClsName.replace(/^class\s+/i, '');
                const secName = stu.current_academic?.section?.name || ledger?.student?.current_academic?.section?.name || '';
                const fatherName = stuFamily.father_name || stu.father_name || '';
                const rawAddress = stuFamily.address || stu.address || '';
                const shortAddress = rawAddress.length > 65 ? `${rawAddress.slice(0, 65).trim()}...` : rawAddress;
                const details = printReceipt.details || [];
                const rDate = printReceipt.payment_date ? String(printReceipt.payment_date).slice(0, 10) : '';
                const schoolName = meta?.school_name || branch?.name || 'School Fee Receipt';
                const affiliatedCode = meta?.affiliated_code || '';
                const tagline = meta?.tagline || '';
                const schoolMeta = [meta?.address || branch?.address, meta?.phone || branch?.mobile].filter(Boolean).join(' • ');
                const sessionName = meta?.session_name || '';
                const leftLogo = meta?.left_logo ? new URL(meta.left_logo, window.location.origin).href : '';
                const rightLogo = meta?.right_logo ? new URL(meta.right_logo, window.location.origin).href : '';
                const totalInWords = amountToWords(printReceipt.total_amount);

                const handleTriggerPrint = () => {
                    const isThermal = printFormat === 'thermal';
                    const rowsHtml = details.length > 0
                        ? details.map((d, i) => `
                            <tr>
                                <td>${i + 1}</td>
                                <td>${d.fee_type?.name || 'Fee'} (${MONTH_NAMES[d.month] || d.month} ${d.year || ''})</td>
                                <td style="text-align:right;">₹${Number(d.amount || 0).toFixed(2)}</td>
                            </tr>
                        `).join('')
                        : `<tr><td>1</td><td>Fee Payment</td><td style="text-align:right;">₹${Number(printReceipt.total_amount || 0).toFixed(2)}</td></tr>`;

                    const win = window.open('', '_blank', 'width=850,height=700');
                    if (!win) return;
                    win.document.write(`
                        <!DOCTYPE html>
                        <html>
                        <head>
                            <title>Invoice ${printReceipt.receipt_no || ''}</title>
                            <style>
                                @page { size: ${isThermal ? '80mm auto' : 'A4'}; margin: ${isThermal ? '4mm' : '14mm'}; }
                                body { font-family: ${isThermal ? 'monospace, sans-serif' : 'Arial, sans-serif'}; font-size: ${isThermal ? '11px' : '13px'}; color: #111; margin: 0; padding: ${isThermal ? '4px' : '12px'}; width: ${isThermal ? '72mm' : '100%'}; box-sizing: border-box; }
                                .center { text-align: center; }
                                .bold { font-weight: 700; }
                                .hdr { display: flex; align-items: center; justify-content: space-between; gap: 12px; border-bottom: ${isThermal ? '1px dashed #333' : '2px solid #0ea5e9'}; margin-bottom: 10px; background: ${isThermal ? 'transparent' : '#f8fafc'}; padding: ${isThermal ? '0 0 8px 0' : '12px 14px'}; border-radius: ${isThermal ? '0' : '6px'}; }
                                .hdr-logo { width: ${isThermal ? '56px' : '120px'}; text-align: center; }
                                .hdr-logo img { max-width: ${isThermal ? '54px' : '115px'}; max-height: ${isThermal ? '54px' : '115px'}; object-fit: contain; }
                                .hdr-center { flex: 1; text-align: center; }
                                .badge-title { display: inline-block; margin-top: 4px; padding: ${isThermal ? '1px 6px' : '2px 14px'}; font-weight: 700; font-size: ${isThermal ? '11px' : '12px'}; letter-spacing: 0.8px; color: ${isThermal ? '#111' : '#0369a1'}; background: ${isThermal ? 'transparent' : '#e0f2fe'}; border: 1px solid ${isThermal ? '#333' : '#7dd3fc'}; border-radius: 4px; }
                                .meta { display: flex; justify-content: space-between; flex-wrap: wrap; gap: 6px; margin-bottom: 10px; font-size: ${isThermal ? '10.5px' : '12px'}; line-height: 1.45; }
                                table { width: 100%; border-collapse: collapse; margin: 8px 0; }
                                th, td { border-bottom: 1px solid #ddd; padding: ${isThermal ? '4px 2px' : '7px 8px'}; text-align: left; }
                                th { background: ${isThermal ? 'transparent' : '#f1f5f9'}; font-size: ${isThermal ? '10.5px' : '12px'}; }
                                .total-row td { border-top: ${isThermal ? '1px dashed #333' : '2px solid #0f172a'}; border-bottom: none; font-weight: 700; font-size: ${isThermal ? '12px' : '14px'}; }
                                .words { margin-top: 8px; padding: ${isThermal ? '4px 0' : '6px 10px'}; background: ${isThermal ? 'transparent' : '#f8fafc'}; border: ${isThermal ? 'none' : '1px solid #e2e8f0'}; border-radius: 4px; font-size: ${isThermal ? '10.5px' : '12px'}; }
                                .footer { margin-top: 14px; border-top: 1px dashed #cbd5e1; padding-top: 8px; text-align: center; font-size: ${isThermal ? '10px' : '11px'}; color: #475569; }
                            </style>
                        </head>
                        <body>
                            <div class="hdr">
                                <div class="hdr-logo">${leftLogo ? `<img src="${leftLogo}" alt="Logo" />` : ''}</div>
                                <div class="hdr-center">
                                    <div class="bold" style="font-size:${isThermal ? '13.5px' : '20px'};letter-spacing:0.4px;text-transform:uppercase;">${schoolName}</div>
                                    ${affiliatedCode ? `<div style="font-size:${isThermal ? '9.5px' : '11px'};color:#334155;font-weight:600;">Affiliated Code: ${affiliatedCode}</div>` : ''}
                                    ${tagline ? `<div style="font-size:${isThermal ? '9.5px' : '11px'};color:#475569;font-style:italic;">${tagline}</div>` : ''}
                                    ${schoolMeta ? `<div style="font-size:${isThermal ? '9.5px' : '11px'};color:#555;">${schoolMeta}</div>` : ''}
                                    ${sessionName ? `<div style="font-size:${isThermal ? '10px' : '11.5px'};color:#334155;font-weight:600;margin-top:2px;">Session: ${sessionName}</div>` : ''}
                                    <div class="badge-title">FEE RECEIPT</div>
                                </div>
                                <div class="hdr-logo">${rightLogo ? `<img src="${rightLogo}" alt="Logo" />` : ''}</div>
                            </div>
                            <div class="meta">
                                <div style="max-width:${isThermal ? '100%' : '62%'};">
                                    <div><strong>Receipt No:</strong> ${printReceipt.receipt_no || '#' + printReceipt.id}</div>
                                    <div><strong>Student:</strong> ${stu.name || ''} (${stu.admission_no || ''})</div>
                                    ${fatherName ? `<div><strong>Father's Name:</strong> ${fatherName}</div>` : ''}
                                    ${shortAddress ? `<div><strong>Address:</strong> ${shortAddress}</div>` : ''}
                                </div>
                                <div style="text-align:${isThermal ? 'left' : 'right'};">
                                    <div><strong>Date:</strong> ${rDate}</div>
                                    <div><strong>Mode:</strong> ${(printReceipt.payment_mode || 'cash').toUpperCase()}</div>
                                    ${clsName ? `<div><strong>Class:</strong> ${clsName}${secName ? ' - ' + secName : ''}</div>` : ''}
                                </div>
                            </div>
                            <table>
                                <thead>
                                    <tr>
                                        <th style="width:28px;">#</th>
                                        <th>Particulars</th>
                                        <th style="text-align:right;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    ${rowsHtml}
                                    <tr class="total-row">
                                        <td colspan="2">Total Paid</td>
                                        <td style="text-align:right;">₹${Number(printReceipt.total_amount || 0).toFixed(2)}</td>
                                    </tr>
                                </tbody>
                            </table>
                            <div class="words"><strong>Amount in Words:</strong> ${totalInWords}</div>
                            <div class="footer">
                                Digital Receipt — Signature is not required.
                            </div>
                            <script>window.onload = function(){ window.print(); };</script>
                        </body>
                        </html>
                    `);
                    win.document.close();
                };

                return (
                    <div className="modal show d-block" style={{ backgroundColor: 'rgba(15, 23, 42, 0.5)' }}>
                        <div className={`modal-dialog modal-dialog-centered ${printFormat === 'thermal' ? 'modal-sm' : 'modal-lg'}`}>
                            <div className="modal-content border-0 shadow rounded-4">
                                <div className="modal-header border-0 pb-2 px-4 pt-3 d-flex justify-content-between align-items-center">
                                    <div className="btn-group btn-group-sm">
                                        <button
                                            type="button"
                                            className={`btn ${printFormat === 'a4' ? 'btn-primary' : 'btn-outline-secondary'}`}
                                            onClick={() => setPrintFormat('a4')}
                                        >
                                            A4 Invoice
                                        </button>
                                        <button
                                            type="button"
                                            className={`btn ${printFormat === 'thermal' ? 'btn-dark' : 'btn-outline-secondary'}`}
                                            onClick={() => setPrintFormat('thermal')}
                                        >
                                            Thermal (80mm)
                                        </button>
                                    </div>
                                    <button type="button" className="btn-close" onClick={() => setPrintReceipt(null)} />
                                </div>
                                <div className="modal-body px-4 py-2">
                                    <div className={`border rounded-3 p-3 bg-white ${printFormat === 'thermal' ? 'font-monospace small' : ''}`}>
                                        <div
                                            className="d-flex align-items-center justify-content-between gap-2 pb-2 mb-3 rounded-2"
                                            style={{
                                                background: printFormat === 'thermal' ? 'transparent' : '#f8fafc',
                                                borderBottom: printFormat === 'thermal' ? '1px dashed #334155' : '2px solid #0ea5e9',
                                                padding: printFormat === 'thermal' ? '0 0 8px 0' : '10px 12px',
                                            }}
                                        >
                                            <div style={{ width: printFormat === 'thermal' ? 56 : 120 }} className="text-start">
                                                {leftLogo && <img src={leftLogo} alt="School Logo" style={{ maxWidth: printFormat === 'thermal' ? 54 : 115, maxHeight: printFormat === 'thermal' ? 54 : 115, objectFit: 'contain' }} />}
                                            </div>
                                            <div className="text-center flex-grow-1">
                                                <div className="fw-bold text-uppercase text-dark" style={{ fontSize: printFormat === 'thermal' ? '13.5px' : '19px', letterSpacing: '0.4px' }}>{schoolName}</div>
                                                {affiliatedCode && <div className="small fw-semibold text-dark" style={{ fontSize: '11px' }}>Affiliated Code: {affiliatedCode}</div>}
                                                {tagline && <div className="small text-muted fst-italic" style={{ fontSize: '11px' }}>{tagline}</div>}
                                                {schoolMeta && <div className="small text-muted" style={{ fontSize: '11.5px' }}>{schoolMeta}</div>}
                                                {sessionName && <div className="small fw-semibold text-secondary" style={{ fontSize: '11.5px' }}>Session: {sessionName}</div>}
                                                <div className="mt-1">
                                                    <span className="badge bg-info-subtle text-primary border border-info-subtle px-3 py-1" style={{ letterSpacing: '0.6px' }}>FEE RECEIPT</span>
                                                </div>
                                            </div>
                                            <div style={{ width: printFormat === 'thermal' ? 56 : 120 }} className="text-end">
                                                {rightLogo && <img src={rightLogo} alt="Right Logo" style={{ maxWidth: printFormat === 'thermal' ? 54 : 115, maxHeight: printFormat === 'thermal' ? 54 : 115, objectFit: 'contain' }} />}
                                            </div>
                                        </div>
                                        <div className="d-flex justify-content-between flex-wrap gap-2 small mb-2">
                                            <div style={{ maxWidth: printFormat === 'thermal' ? '100%' : '64%' }}>
                                                <div><strong>Receipt No:</strong> {printReceipt.receipt_no || `#${printReceipt.id}`}</div>
                                                <div><strong>Student:</strong> {stu.name} ({stu.admission_no})</div>
                                                {fatherName && <div><strong>Father's Name:</strong> {fatherName}</div>}
                                                {shortAddress && <div><strong>Address:</strong> {shortAddress}</div>}
                                            </div>
                                            <div className={printFormat === 'thermal' ? '' : 'text-end'}>
                                                <div><strong>Date:</strong> {rDate}</div>
                                                <div><strong>Mode:</strong> {(printReceipt.payment_mode || 'cash').toUpperCase()}</div>
                                                {clsName && <div><strong>Class:</strong> {clsName}{secName ? ` - ${secName}` : ''}</div>}
                                            </div>
                                        </div>
                                        <table className="table table-sm table-bordered mb-2" style={{ fontSize: printFormat === 'thermal' ? '11px' : '13px' }}>
                                            <thead className="table-light">
                                                <tr>
                                                    <th>#</th>
                                                    <th>Particulars</th>
                                                    <th className="text-end">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                {details.length > 0 ? details.map((d, i) => (
                                                    <tr key={d.id || i}>
                                                        <td>{i + 1}</td>
                                                        <td>{d.fee_type?.name || 'Fee'} ({MONTH_NAMES[d.month] || d.month} {d.year || ''})</td>
                                                        <td className="text-end">₹{Number(d.amount || 0).toFixed(2)}</td>
                                                    </tr>
                                                )) : (
                                                    <tr>
                                                        <td>1</td>
                                                        <td>Fee Payment</td>
                                                        <td className="text-end">₹{Number(printReceipt.total_amount || 0).toFixed(2)}</td>
                                                    </tr>
                                                )}
                                            </tbody>
                                            <tfoot>
                                                <tr className="table-light fw-bold">
                                                    <td colSpan={2}>Total Paid</td>
                                                    <td className="text-end text-success">₹{Number(printReceipt.total_amount || 0).toFixed(2)}</td>
                                                </tr>
                                            </tfoot>
                                        </table>
                                        <div className="bg-light border rounded-2 px-2 py-1 small mb-2">
                                            <strong>Amount in Words:</strong> {totalInWords}
                                        </div>
                                        <div className="border-top pt-2 mt-2 text-center text-muted" style={{ fontSize: '11px' }}>
                                            Digital Receipt — Signature is not required.
                                        </div>
                                    </div>
                                </div>
                                <div className="modal-footer border-0 px-4 pb-3 pt-1">
                                    <button type="button" className="btn btn-light btn-sm" onClick={() => setPrintReceipt(null)}>Close</button>
                                    <button type="button" className="btn btn-primary btn-sm" onClick={handleTriggerPrint}>
                                        <Printer size={13} /> Print {printFormat === 'thermal' ? 'Thermal (80mm)' : 'A4'}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                );
            })()}
        </div>
    );
}
