import React, { useEffect, useState } from 'react';
import { Save } from 'lucide-react';
import { apiRequest } from '../../../services/api';

export default function NewAdmissionPage({ onNavigate }) {
    const [meta, setMeta] = useState({ classes: [], sections: [], houses: [], religions: [], categories: [], castes: [], occupations: [], blood_groups: [], educations: [], families: [], registrations: [] });
    const [form, setForm] = useState({
        registration_id: '',
        family_id: '',
        admission_no: '',
        admission_date: new Date().toISOString().slice(0, 10),
        name: '',
        gender: 'Male',
        dob: '',
        blood_group: '',
        class_id: '',
        section_id: '',
        roll_no: '',
        house_id: '',
        religion_id: '',
        category_id: '',
        caste_id: '',
        father_name: '',
        father_phone: '',
        father_education: '',
        father_occupation: '',
        mother_name: '',
        mother_phone: '',
        mother_education: '',
        mother_occupation: '',
        primary_contact: 'father',
        guardian_name: '',
        guardian_mobile: '',
        guardian_relation: '',
        parent_email: '',
        phone: '',
        email: '',
        address: '',
    });
    const [saving, setSaving] = useState(false);
    const [feedback, setFeedback] = useState(null);

    useEffect(() => {
        apiRequest('/api/school/student/meta').then(setMeta);
    }, []);

    useEffect(() => {
        if (!form.class_id || !form.section_id) {
            return;
        }
        let cancelled = false;
        apiRequest(`/api/school/student/next-roll-no?class_id=${form.class_id}&section_id=${form.section_id}`)
            .then((res) => {
                if (!cancelled && res?.next_roll_no !== undefined) {
                    setForm((p) => ({ ...p, roll_no: String(res.next_roll_no) }));
                }
            })
            .catch(() => {});
        return () => {
            cancelled = true;
        };
    }, [form.class_id, form.section_id]);

    const filteredSections = meta.sections.filter((s) => String(s.class_id) === String(form.class_id));
    const filteredCategories = form.religion_id
        ? (meta.categories || []).filter((cat) => String(cat.religion_id) === String(form.religion_id))
        : [];
    const filteredCastes = form.category_id
        ? (meta.castes || []).filter((c) => String(c.category_id) === String(form.category_id))
        : [];

    const handleRegSelect = (regId) => {
        const reg = meta.registrations.find((r) => String(r.id) === String(regId));
        if (reg) {
            setForm((p) => ({
                ...p,
                registration_id: regId,
                name: reg.name || '',
                gender: reg.gender || 'Male',
                dob: reg.dob || '',
                class_id: String(reg.current_academic?.class_id || ''),
                father_name: reg.family?.father_name || '',
                father_phone: reg.family?.father_mobile || reg.student_mobile || '',
                mother_name: reg.family?.mother_name || '',
                email: reg.student_email || '',
                address: reg.family?.address || '',
            }));
        } else {
            setForm((p) => ({ ...p, registration_id: '' }));
        }
    };

    const handleSubmit = async (e) => {
        e.preventDefault();
        setSaving(true);
        setFeedback(null);
        try {
            const res = await apiRequest('/api/school/student/admissions', {
                method: 'POST',
                body: JSON.stringify(form),
            });
            setFeedback({ type: 'success', text: `${res.message} (Adm No: ${res.item?.admission_no})` });
            setForm((p) => ({ ...p, name: '', admission_no: '', father_name: '', father_phone: '', mother_name: '', phone: '', email: '', address: '' }));
        } catch (err) {
            setFeedback({ type: 'danger', text: err.message });
        } finally {
            setSaving(false);
        }
    };

    return (
        <div className="erp-section-card">
            <div className="d-flex justify-content-between align-items-center pb-3 mb-3 border-bottom">
                <div>
                    <h6 className="fw-bold text-dark mb-0" style={{ fontSize: '15px' }}>New Student Admission</h6>
                    <div className="text-muted" style={{ fontSize: '11.5px' }}>Admit a new student with academic enrollment &amp; family linking</div>
                </div>
                {onNavigate && (
                    <button type="button" onClick={() => onNavigate('/school/students/students')} className="btn btn-erp-outline btn-sm">
                        Student List
                    </button>
                )}
            </div>

            {feedback && <div className={`alert alert-${feedback.type} py-2 px-3 small rounded-3`}>{feedback.text}</div>}

            <form onSubmit={handleSubmit}>
                <div className="row g-3">
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">IMPORT FROM REGISTRATION (Optional)</label>
                        <select className="form-select form-select-sm" value={form.registration_id} onChange={(e) => handleRegSelect(e.target.value)}>
                            <option value="">-- Direct New Admission --</option>
                            {meta.registrations.map((r) => <option key={r.id} value={r.id}>{r.admission_no} - {r.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-6">
                        <label className="form-label text-muted small fw-bold">LINK EXISTING FAMILY (Optional)</label>
                        <select className="form-select form-select-sm" value={form.family_id} onChange={(e) => setForm({ ...form, family_id: e.target.value })}>
                            <option value="">-- Create New Family Profile --</option>
                            {meta.families.map((f) => <option key={f.id} value={f.id}>FAM-{f.id} - {f.father_name} ({f.father_mobile})</option>)}
                        </select>
                    </div>

                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">STUDENT FULL NAME *</label>
                        <input type="text" className="form-control form-control-sm" value={form.name} onChange={(e) => setForm({ ...form, name: e.target.value })} required />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">ADMISSION NO (Auto if blank)</label>
                        <input type="text" className="form-control form-control-sm" value={form.admission_no} onChange={(e) => setForm({ ...form, admission_no: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">ADMISSION DATE</label>
                        <input type="date" className="form-control form-control-sm" value={form.admission_date} onChange={(e) => setForm({ ...form, admission_date: e.target.value })} />
                    </div>

                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">CLASS *</label>
                        <select className="form-select form-select-sm" value={form.class_id} onChange={(e) => setForm({ ...form, class_id: e.target.value, section_id: '', roll_no: '' })} required>
                            <option value="">-- Select Class --</option>
                            {meta.classes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">SECTION *</label>
                        <select className="form-select form-select-sm" value={form.section_id} onChange={(e) => setForm({ ...form, section_id: e.target.value })} required>
                            <option value="">-- Select Section --</option>
                            {filteredSections.map((s) => <option key={s.id} value={s.id}>{s.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">ROLL NO (Auto Assigned)</label>
                        <input type="number" className="form-control form-control-sm bg-light" value={form.roll_no} readOnly placeholder="Select Class & Section" />
                    </div>

                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">GENDER</label>
                        <select className="form-select form-select-sm" value={form.gender} onChange={(e) => setForm({ ...form, gender: e.target.value })}>
                            <option value="Male">Male</option>
                            <option value="Female">Female</option>
                            <option value="Other">Other</option>
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">DATE OF BIRTH</label>
                        <input type="date" className="form-control form-control-sm" value={form.dob} onChange={(e) => setForm({ ...form, dob: e.target.value })} />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">BLOOD GROUP</label>
                        <select className="form-select form-select-sm" value={form.blood_group} onChange={(e) => setForm({ ...form, blood_group: e.target.value })}>
                            <option value="">-- Select Blood Group --</option>
                            {(meta.blood_groups || []).map((b) => <option key={b.id} value={b.name}>{b.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">HOUSE</label>
                        <select className="form-select form-select-sm" value={form.house_id} onChange={(e) => setForm({ ...form, house_id: e.target.value })}>
                            <option value="">-- Select House --</option>
                            {meta.houses.map((h) => <option key={h.id} value={h.id}>{h.name}</option>)}
                        </select>
                    </div>

                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">RELIGION</label>
                        <select className="form-select form-select-sm" value={form.religion_id} onChange={(e) => setForm({ ...form, religion_id: e.target.value, category_id: '', caste_id: '' })}>
                            <option value="">-- Select Religion --</option>
                            {meta.religions.map((r) => <option key={r.id} value={r.id}>{r.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">CATEGORY</label>
                        <select
                            className="form-select form-select-sm"
                            value={form.category_id}
                            disabled={!form.religion_id}
                            onChange={(e) => setForm({ ...form, category_id: e.target.value, caste_id: '' })}
                        >
                            <option value="">{form.religion_id ? '-- Select Category --' : '-- Select Religion First --'}</option>
                            {filteredCategories.map((cat) => <option key={cat.id} value={cat.id}>{cat.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">CASTE</label>
                        <select
                            className="form-select form-select-sm"
                            value={form.caste_id}
                            disabled={!form.category_id}
                            onChange={(e) => setForm({ ...form, caste_id: e.target.value })}
                        >
                            <option value="">{form.category_id ? '-- Select Caste --' : '-- Select Category First --'}</option>
                            {filteredCastes.map((c) => <option key={c.id} value={c.id}>{c.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">EMAIL</label>
                        <input type="email" className="form-control form-control-sm" value={form.email} onChange={(e) => setForm({ ...form, email: e.target.value })} />
                    </div>

                    <div className="col-12 mt-3 pt-2 border-top">
                        <h6 className="fw-bold text-primary mb-0" style={{ fontSize: '13px' }}>
                            Parent &amp; Guardian Details (Used for Parent Portal Login &amp; Credentials)
                        </h6>
                    </div>

                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">MAIN PARENT / PRIMARY CONTACT *</label>
                        <select className="form-select form-select-sm" value={form.primary_contact} onChange={(e) => setForm({ ...form, primary_contact: e.target.value })}>
                            <option value="father">Father</option>
                            <option value="mother">Mother</option>
                            <option value="guardian">Guardian (Other)</option>
                        </select>
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">PARENT EMAIL (FOR LOGIN CREDENTIALS)</label>
                        <input type="email" className="form-control form-control-sm" placeholder="parent@email.com" value={form.parent_email} onChange={(e) => setForm({ ...form, parent_email: e.target.value })} />
                    </div>
                    <div className="col-md-4">
                        <label className="form-label text-muted small fw-bold">STUDENT MOBILE (FOR STUDENT LOGIN)</label>
                        <input type="text" className="form-control form-control-sm" placeholder="Optional student mobile" value={form.phone} onChange={(e) => setForm({ ...form, phone: e.target.value })} />
                    </div>

                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">FATHER NAME *</label>
                        <input type="text" className="form-control form-control-sm" value={form.father_name} onChange={(e) => setForm({ ...form, father_name: e.target.value })} required />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">FATHER PHONE *</label>
                        <input type="text" className="form-control form-control-sm" value={form.father_phone} onChange={(e) => setForm({ ...form, father_phone: e.target.value })} required />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">FATHER EDUCATION</label>
                        <select className="form-select form-select-sm" value={form.father_education} onChange={(e) => setForm({ ...form, father_education: e.target.value })}>
                            <option value="">-- Select Education --</option>
                            {(meta.educations || []).map((ed) => <option key={ed.id} value={ed.name}>{ed.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">FATHER OCCUPATION</label>
                        <select className="form-select form-select-sm" value={form.father_occupation} onChange={(e) => setForm({ ...form, father_occupation: e.target.value })}>
                            <option value="">-- Select Occupation --</option>
                            {(meta.occupations || []).map((oc) => <option key={oc.id} value={oc.name}>{oc.name}</option>)}
                        </select>
                    </div>

                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">MOTHER NAME</label>
                        <input type="text" className="form-control form-control-sm" value={form.mother_name} onChange={(e) => setForm({ ...form, mother_name: e.target.value })} />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">MOTHER PHONE</label>
                        <input type="text" className="form-control form-control-sm" value={form.mother_phone} onChange={(e) => setForm({ ...form, mother_phone: e.target.value })} />
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">MOTHER EDUCATION</label>
                        <select className="form-select form-select-sm" value={form.mother_education} onChange={(e) => setForm({ ...form, mother_education: e.target.value })}>
                            <option value="">-- Select Education --</option>
                            {(meta.educations || []).map((ed) => <option key={ed.id} value={ed.name}>{ed.name}</option>)}
                        </select>
                    </div>
                    <div className="col-md-3">
                        <label className="form-label text-muted small fw-bold">MOTHER OCCUPATION</label>
                        <select className="form-select form-select-sm" value={form.mother_occupation} onChange={(e) => setForm({ ...form, mother_occupation: e.target.value })}>
                            <option value="">-- Select Occupation --</option>
                            {(meta.occupations || []).map((oc) => <option key={oc.id} value={oc.name}>{oc.name}</option>)}
                        </select>
                    </div>

                    {form.primary_contact === 'guardian' && (
                        <>
                            <div className="col-md-4">
                                <label className="form-label text-muted small fw-bold">GUARDIAN NAME *</label>
                                <input type="text" className="form-control form-control-sm" value={form.guardian_name} onChange={(e) => setForm({ ...form, guardian_name: e.target.value })} required />
                            </div>
                            <div className="col-md-4">
                                <label className="form-label text-muted small fw-bold">GUARDIAN PHONE *</label>
                                <input type="text" className="form-control form-control-sm" value={form.guardian_mobile} onChange={(e) => setForm({ ...form, guardian_mobile: e.target.value })} required />
                            </div>
                            <div className="col-md-4">
                                <label className="form-label text-muted small fw-bold">RELATION WITH STUDENT</label>
                                <input type="text" className="form-control form-control-sm" placeholder="e.g. Uncle, Grandfather" value={form.guardian_relation} onChange={(e) => setForm({ ...form, guardian_relation: e.target.value })} />
                            </div>
                        </>
                    )}

                    <div className="col-12">
                        <label className="form-label text-muted small fw-bold">ADDRESS</label>
                        <textarea rows={2} className="form-control form-control-sm" value={form.address} onChange={(e) => setForm({ ...form, address: e.target.value })} />
                    </div>
                </div>
                <div className="mt-4">
                    <button type="submit" disabled={saving} className="btn btn-erp-cyan btn-sm">
                        <Save size={14} /> {saving ? 'Admitting...' : 'Complete Admission'}
                    </button>
                </div>
            </form>
        </div>
    );
}

