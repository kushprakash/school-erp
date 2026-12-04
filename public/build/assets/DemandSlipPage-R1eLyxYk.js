import{r as d,j as e,a as k}from"./app-9nO3cWyg.js";import{P}from"./printer-BPIddw7V.js";function B(){const[z,C]=d.useState([]),[D,A]=d.useState([]),[r,L]=d.useState(""),[p,v]=d.useState(""),[l,F]=d.useState(new Date().toISOString().slice(0,7)),[u,M]=d.useState([]),[h,b]=d.useState([]),[m,N]=d.useState(null),[a,E]=d.useState(null),[y,w]=d.useState(!1),_=async()=>{const t=new URLSearchParams;r&&t.set("class_id",r),p&&t.set("section_id",p);const s=await k(`/api/school/fees/demand-slip?${t.toString()}`);C(s.classes||[]),A(s.sections||[]),M(s.students||[]),b([])};d.useEffect(()=>{_()},[]);const I=async()=>{w(!0);try{const t=await k("/api/school/fees/demand-slip/generate",{method:"POST",body:JSON.stringify({student_ids:h,month:l})});N(t.slips||[]),E(t.meta||null)}finally{w(!1)}};if(m){const t=()=>{const s=a?.left_logo?new URL(a.left_logo,window.location.origin).href:"",o=a?.right_logo?new URL(a.right_logo,window.location.origin).href:"",x=a?.school_name||"School",c=[a?.address,a?.phone].filter(Boolean).join(" • "),g=m.map(n=>{const S=n.student?.family?.father_name||n.student?.father_name||"",j=n.student?.family?.address||n.student?.address||"",$=j.length>55?`${j.slice(0,55).trim()}...`:j,R=(n.student?.current_academic?.school_class?.name||"—").replace(/^class\s+/i,""),H=n.student?.current_academic?.section?.name?` - ${n.student.current_academic.section.name}`:"",O=(n.target_month?.fee_items||[]).length===0?'<tr><td colspan="4" style="text-align:center;color:#666;">No fee heads for this month</td></tr>':(n.target_month?.fee_items||[]).map(f=>`
                        <tr>
                            <td>${f.type_name}</td>
                            <td style="text-align:right;">₹${f.amount}</td>
                            <td style="text-align:right;color:#15803d;">₹${f.paid}</td>
                            <td style="text-align:right;font-weight:600;">₹${f.due}</td>
                        </tr>
                    `).join("");return`
                    <div class="slip-card">
                        <div class="hdr">
                            <div class="hdr-logo">${s?`<img src="${s}" alt="Logo" />`:""}</div>
                            <div class="hdr-center">
                                <div class="school-name">${x}</div>
                                ${a?.affiliated_code?`<div class="session">Affiliated Code: ${a.affiliated_code}</div>`:""}
                                ${a?.tagline?`<div class="tagline">${a.tagline}</div>`:""}
                                ${c?`<div class="school-meta">${c}</div>`:""}
                                ${a?.session_name?`<div class="session">Session: ${a.session_name}</div>`:""}
                                <div class="badge-title">DEMAND SLIP</div>
                            </div>
                            <div class="hdr-logo">${o?`<img src="${o}" alt="Logo" />`:""}</div>
                        </div>
                        <div class="stu-row">
                            <div>
                                <div class="stu-name">${n.student?.name||"Student"} (${n.student?.admission_no||""})</div>
                                ${S?`<div>Father's Name: <strong>${S}</strong></div>`:""}
                                <div>Class: ${R}${H}</div>
                                ${$?`<div>Address: ${$}</div>`:""}
                            </div>
                            <span class="month-pill">${n.target_month?.label||l}</span>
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
                                ${Number(n.pre_dues||0)>0?`<tr class="pre-dues"><td colspan="3"><strong>Pre Dues (Previous Months)</strong></td><td style="text-align:right;color:#dc2626;font-weight:700;">₹${n.pre_dues}</td></tr>`:""}
                                ${O}
                                ${Number(n.advance_paid||0)>0?`<tr class="adv-paid"><td colspan="3"><strong>Advance Paid Credit</strong></td><td style="text-align:right;color:#15803d;font-weight:700;">-₹${n.advance_paid}</td></tr>`:""}
                            </tbody>
                            <tfoot>
                                <tr class="net-row">
                                    <th colspan="3">Net Payable</th>
                                    <th style="text-align:right;color:#dc2626;">₹${n.net_payable??0}</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                `}).join(""),i=window.open("","_blank","width=950,height=750");i&&(i.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <title>Demand Slips - ${l}</title>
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
                    <div class="grid">${g}</div>
                    <script>window.onload = function(){ window.print(); };<\/script>
                </body>
                </html>
            `),i.document.close())};return e.jsxs("div",{className:"erp-section-card",children:[e.jsxs("div",{className:"d-flex justify-content-between align-items-center mb-3 d-print-none",children:[e.jsxs("div",{children:[e.jsxs("h6",{className:"fw-bold mb-0",children:["Demand Slips — ",l," (",m.length,")"]}),e.jsx("div",{className:"text-muted small",children:"Preview only (no database insert)"})]}),e.jsxs("div",{className:"d-flex gap-2",children:[e.jsx("button",{type:"button",onClick:()=>N(null),className:"btn btn-erp-outline btn-sm",children:"Back"}),e.jsxs("button",{type:"button",onClick:t,className:"btn btn-erp-cyan btn-sm",children:[e.jsx(P,{size:14})," Print"]})]})]}),e.jsx("div",{className:"row g-3",children:m.map((s,o)=>{const x=s.student?.family?.father_name||s.student?.father_name||"",c=s.student?.family?.address||s.student?.address||"",g=c.length>55?`${c.slice(0,55).trim()}...`:c;return e.jsx("div",{className:"col-md-6",children:e.jsxs("div",{className:"border rounded-3 p-3 bg-white",children:[e.jsxs("div",{className:"d-flex align-items-center justify-content-between gap-2 border-bottom pb-2 mb-2 bg-light rounded-2 px-2 py-2",children:[e.jsx("div",{style:{width:92},className:"text-start",children:a?.left_logo&&e.jsx("img",{src:a.left_logo,alt:"School Logo",style:{maxWidth:88,maxHeight:88,objectFit:"contain"}})}),e.jsxs("div",{className:"text-center flex-grow-1",children:[e.jsx("div",{className:"fw-bold text-dark text-uppercase",style:{fontSize:"15px"},children:a?.school_name||"School"}),a?.affiliated_code&&e.jsxs("div",{className:"text-dark fw-semibold",style:{fontSize:"10.5px"},children:["Affiliated Code: ",a.affiliated_code]}),a?.tagline&&e.jsx("div",{className:"text-muted fst-italic",style:{fontSize:"10.5px"},children:a.tagline}),(a?.address||a?.phone)&&e.jsx("div",{className:"text-muted",style:{fontSize:"10.5px"},children:[a.address,a.phone].filter(Boolean).join(" • ")}),a?.session_name&&e.jsxs("div",{className:"text-secondary fw-semibold",style:{fontSize:"11px"},children:["Session: ",a.session_name]}),e.jsx("div",{className:"mt-1",children:e.jsx("span",{className:"badge bg-info-subtle text-primary border border-info-subtle px-2 py-1",style:{fontSize:"10.5px"},children:"DEMAND SLIP"})})]}),e.jsx("div",{style:{width:92},className:"text-end",children:a?.right_logo&&e.jsx("img",{src:a.right_logo,alt:"Right Logo",style:{maxWidth:88,maxHeight:88,objectFit:"contain"}})})]}),e.jsxs("div",{className:"d-flex justify-content-between align-items-start border-bottom pb-2 mb-2",children:[e.jsxs("div",{children:[e.jsxs("div",{className:"fw-bold text-dark",children:[s.student?.name||"Student"," (",s.student?.admission_no,")"]}),x&&e.jsxs("div",{className:"small text-muted",children:["Father's Name: ",e.jsx("strong",{className:"text-dark",children:x})]}),e.jsxs("div",{className:"small text-muted",children:["Class: ",(s.student?.current_academic?.school_class?.name||"—").replace(/^class\s+/i,"")," ",s.student?.current_academic?.section?.name?`- ${s.student.current_academic.section.name}`:""]}),g&&e.jsxs("div",{className:"small text-muted",children:["Address: ",g]})]}),e.jsx("span",{className:"badge bg-info-subtle text-info",children:s.target_month?.label||l})]}),e.jsxs("table",{className:"table table-sm table-bordered mb-2",style:{fontSize:"12px"},children:[e.jsx("thead",{className:"table-light",children:e.jsxs("tr",{children:[e.jsx("th",{children:"Fee Head"}),e.jsx("th",{className:"text-end",children:"Fee"}),e.jsx("th",{className:"text-end",children:"Paid"}),e.jsx("th",{className:"text-end",children:"Due"})]})}),e.jsxs("tbody",{children:[Number(s.pre_dues||0)>0&&e.jsxs("tr",{className:"table-warning",children:[e.jsx("td",{className:"fw-bold",colSpan:3,children:"Pre Dues (Previous Months)"}),e.jsxs("td",{className:"text-end fw-bold text-danger",children:["₹",s.pre_dues]})]}),(s.target_month?.fee_items||[]).length===0?e.jsx("tr",{children:e.jsx("td",{colSpan:4,className:"text-center text-muted",children:"No fee heads for this month"})}):(s.target_month?.fee_items||[]).map((i,n)=>e.jsxs("tr",{children:[e.jsx("td",{children:i.type_name}),e.jsxs("td",{className:"text-end",children:["₹",i.amount]}),e.jsxs("td",{className:"text-end text-success",children:["₹",i.paid]}),e.jsxs("td",{className:"text-end fw-semibold",children:["₹",i.due]})]},n)),Number(s.advance_paid||0)>0&&e.jsxs("tr",{className:"table-success",children:[e.jsx("td",{className:"fw-bold",colSpan:3,children:"Advance Paid Credit"}),e.jsxs("td",{className:"text-end fw-bold text-success",children:["-₹",s.advance_paid]})]})]}),e.jsx("tfoot",{children:e.jsxs("tr",{className:"table-light",children:[e.jsx("th",{colSpan:3,children:"Net Payable"}),e.jsxs("th",{className:"text-end text-danger",children:["₹",s.net_payable??0]})]})})]})]})},o)})})]})}return e.jsxs("div",{className:"erp-section-card",children:[e.jsxs("div",{className:"d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom",children:[e.jsxs("div",{children:[e.jsx("h6",{className:"fw-bold text-dark mb-0",style:{fontSize:"15px"},children:"Fee Demand Slip"}),e.jsx("div",{className:"text-muted",style:{fontSize:"11.5px"},children:"Select Month, Class & Students to print Demand Slip (Pre Dues + Current Month - Paid)"})]}),e.jsxs("div",{className:"d-flex flex-wrap gap-2",children:[e.jsx("input",{type:"month",className:"form-control form-control-sm",style:{width:"160px"},value:l,onChange:t=>F(t.target.value)}),e.jsxs("select",{className:"form-select form-select-sm",value:r,onChange:t=>{L(t.target.value),v("")},children:[e.jsx("option",{value:"",children:"-- Class --"}),z.map(t=>e.jsx("option",{value:t.id,children:t.name},t.id))]}),e.jsxs("select",{className:"form-select form-select-sm",value:p,onChange:t=>v(t.target.value),children:[e.jsx("option",{value:"",children:"-- Section --"}),D.filter(t=>String(t.class_id)===String(r)).map(t=>e.jsx("option",{value:t.id,children:t.name},t.id))]}),e.jsx("button",{type:"button",onClick:_,className:"btn btn-erp-cyan btn-sm",disabled:!r,children:"Load"})]})]}),u.length>0&&e.jsxs(e.Fragment,{children:[e.jsx("div",{className:"mb-3",children:e.jsxs("button",{type:"button",onClick:I,disabled:h.length===0||y,className:"btn btn-erp-cyan btn-sm",children:[e.jsx(P,{size:14})," ",y?"Generating...":`Preview & Print Demand Slip (${h.length})`]})}),e.jsxs("table",{className:"table table-modern align-middle mb-0",children:[e.jsx("thead",{children:e.jsxs("tr",{children:[e.jsx("th",{style:{width:"40px"},children:e.jsx("input",{type:"checkbox",onChange:t=>b(t.target.checked?u.map(s=>s.id):[])})}),e.jsx("th",{children:"ADM NO"}),e.jsx("th",{children:"STUDENT"}),e.jsx("th",{children:"CLASS"})]})}),e.jsx("tbody",{children:u.map(t=>e.jsxs("tr",{children:[e.jsx("td",{children:e.jsx("input",{type:"checkbox",checked:h.includes(t.id),onChange:()=>b(s=>s.includes(t.id)?s.filter(o=>o!==t.id):[...s,t.id])})}),e.jsx("td",{className:"fw-bold",children:t.admission_no}),e.jsx("td",{children:t.name}),e.jsxs("td",{children:[t.current_academic?.school_class?.name," - ",t.current_academic?.section?.name]})]},t.id))})]})]})]})}export{B as default};
