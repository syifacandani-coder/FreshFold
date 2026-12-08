// ---------- UNDUH EXCEL (.xlsx) untuk Jurnal & Laporan Keuangan ----------
// File .xlsx dibuat langsung di browser (tanpa library). Isi: Laba Rugi, Neraca, Jurnal Umum, Buku Besar, Mutasi Kas
// untuk periode yang sedang dipilih di halaman ini.
const XL_NS = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
const XL_REL = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
const XL_HEAD = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
const XL_STYLES = (() => {
    const ln = (t, st, c) => `<${t} style="${st}"><color rgb="${c}"/></${t}>`, G = 'FFE0E7E3';
    const bd = top => '<border>' + ln('left', 'thin', G) + ln('right', 'thin', G) + ln('top', top ? 'medium' : 'thin', top ? 'FF176B55' : G) + ln('bottom', 'thin', G) + '<diagonal/></border>';
    const fnt = (b, sz, c) => `<font>${b ? '<b/>' : ''}<sz val="${sz}"/>${c ? `<color rgb="${c}"/>` : ''}<name val="Calibri"/></font>`;
    const fill = c => `<fill><patternFill patternType="solid"><fgColor rgb="${c}"/><bgColor indexed="64"/></patternFill></fill>`;
    // [numFmt, font, fill, border, align, wrap] -> indeks style 0..14
    const xfs = [[0, 0, 0, 0], [0, 3, 0, 0], [0, 4, 0, 0], [0, 1, 2, 0, 'left'], [0, 1, 2, 0, 'right'], [0, 0, 0, 1], [164, 0, 0, 1, 'left'],
        [3, 5, 0, 1, 'right'], [3, 6, 0, 1, 'right'], [165, 0, 0, 1, 'right'], [0, 2, 3, 2], [165, 2, 3, 2, 'right'], [0, 2, 3, 1], [165, 2, 3, 1, 'right'], [0, 0, 0, 1, '', 1]];
    return XL_HEAD + '<styleSheet xmlns="' + XL_NS + '"><numFmts count="2"><numFmt numFmtId="164" formatCode="dd/mm/yyyy"/><numFmt numFmtId="165" formatCode="#,##0;[Red]-#,##0"/></numFmts>' +
        '<fonts count="7">' + [fnt(0, 11), fnt(1, 11, 'FFFFFFFF'), fnt(1, 11), fnt(1, 16, 'FF176B55'), fnt(0, 10, 'FF7C8982'), fnt(0, 11, 'FF28764E'), fnt(0, 11, 'FFC05E4E')].join('') + '</fonts>' +
        '<fills count="4"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>' + fill('FF176B55') + fill('FFE8F5EF') + '</fills>' +
        '<borders count="3"><border><left/><right/><top/><bottom/><diagonal/></border>' + bd(0) + bd(1) + '</borders>' +
        '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs><cellXfs count="' + xfs.length + '">' +
        xfs.map(([n, f, fl, b, h, w]) => `<xf numFmtId="${n}" fontId="${f}" fillId="${fl}" borderId="${b}" xfId="0" applyNumberFormat="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center"${h ? ` horizontal="${h}"` : ''}${w ? ' wrapText="1"' : ''}/></xf>`).join('') +
        '</cellXfs><cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles></styleSheet>';
})();

const xlEsc = s => String(s).replace(/[\u0000-\u0008\u000B\u000C\u000E-\u001F]/g, '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;');
const xlNum = v => { const t = (Math.round((Number(v) || 0) * 100) / 100).toFixed(2); return t.replace(/\.?0+$/, ''); };
const xlSerial = d => { const [y, m, dd] = String(d).slice(0, 10).split('-').map(Number); return Math.round((Date.UTC(y, m - 1, dd) - Date.UTC(1899, 11, 30)) / 86400000); };
const X = {
    t: (v, s = 5) => ({ k: 't', v: String(v == null ? '' : v), s }),
    n: (v, s = 9) => ({ k: 'n', v: Number(v) || 0, s }),
    d: (v, s = 6) => ({ k: 'd', v, s }),
    f: (f, v, s = 9) => ({ k: 'f', f, v: Number(v) || 0, s }),
    e: (s = 5) => ({ k: 'e', s })
};

function xlSheetXml(rows, widths, o) {
    const hdr = o.header || 1;
    let x = XL_HEAD + '<worksheet xmlns="' + XL_NS + '"><sheetPr><pageSetUpPr fitToPage="1"/></sheetPr>' +
        '<sheetViews><sheetView showGridLines="0" workbookViewId="0"><pane ySplit="' + hdr + '" topLeftCell="A' + (hdr + 1) + '" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>' +
        '<sheetFormatPr defaultRowHeight="15"/><cols>' +
        widths.map((w, i) => '<col min="' + (i + 1) + '" max="' + (i + 1) + '" width="' + w + '" customWidth="1"/>').join('') + '</cols><sheetData>';
    rows.forEach((row, ri) => {
        const r = ri + 1, ht = o.heights && o.heights[r] ? ' ht="' + o.heights[r] + '" customHeight="1"' : '';
        x += '<row r="' + r + '"' + ht + '>';
        row.forEach((c, ci) => {
            if (!c) return;
            const ref = String.fromCharCode(65 + ci) + r, st = ' s="' + c.s + '"';
            if (c.k === 't') x += '<c r="' + ref + '"' + st + ' t="inlineStr"><is><t xml:space="preserve">' + xlEsc(c.v) + '</t></is></c>';
            else if (c.k === 'n') x += '<c r="' + ref + '"' + st + '><v>' + xlNum(c.v) + '</v></c>';
            else if (c.k === 'd') x += '<c r="' + ref + '"' + st + '><v>' + xlSerial(c.v) + '</v></c>';
            else if (c.k === 'e') x += '<c r="' + ref + '"' + st + '/>';
            else x += '<c r="' + ref + '"' + st + '><f>' + xlEsc(c.f) + '</f><v>' + xlNum(c.v) + '</v></c>';
        });
        x += '</row>';
    });
    x += '</sheetData>';
    if (o.filter) x += '<autoFilter ref="' + o.filter + '"/>';
    return x + '<pageMargins left="0.5" right="0.5" top="0.6" bottom="0.6" header="0.3" footer="0.3"/>' +
        '<pageSetup paperSize="9" orientation="' + (o.landscape ? 'landscape' : 'portrait') + '" fitToWidth="1" fitToHeight="0"/></worksheet>';
}

const XL_CRC = (() => { const t = new Uint32Array(256); for (let n = 0; n < 256; n++) { let c = n; for (let k = 0; k < 8; k++) c = c & 1 ? 0xEDB88320 ^ (c >>> 1) : c >>> 1; t[n] = c >>> 0; } return t; })();
function xlCrc(b) { let c = 0xFFFFFFFF; for (let i = 0; i < b.length; i++) c = XL_CRC[(c ^ b[i]) & 0xFF] ^ (c >>> 8); return (c ^ 0xFFFFFFFF) >>> 0; }
function xlZip(files) {
    const enc = new TextEncoder(), parts = [], cds = [], now = new Date();
    const dt = ((now.getFullYear() - 1980) << 9) | ((now.getMonth() + 1) << 5) | now.getDate();
    const tm = (now.getHours() << 11) | (now.getMinutes() << 5) | (now.getSeconds() >> 1);
    let off = 0;
    for (const f of files) {
        const nb = enc.encode(f.name), db = enc.encode(f.data), crc = xlCrc(db);
        const lh = new DataView(new ArrayBuffer(30));
        lh.setUint32(0, 0x04034b50, true); lh.setUint16(4, 20, true); lh.setUint16(6, 0x0800, true); lh.setUint16(8, 0, true);
        lh.setUint16(10, tm, true); lh.setUint16(12, dt, true); lh.setUint32(14, crc, true);
        lh.setUint32(18, db.length, true); lh.setUint32(22, db.length, true); lh.setUint16(26, nb.length, true); lh.setUint16(28, 0, true);
        parts.push(new Uint8Array(lh.buffer), nb, db);
        const ch = new DataView(new ArrayBuffer(46));
        ch.setUint32(0, 0x02014b50, true); ch.setUint16(4, 20, true); ch.setUint16(6, 20, true); ch.setUint16(8, 0x0800, true); ch.setUint16(10, 0, true);
        ch.setUint16(12, tm, true); ch.setUint16(14, dt, true); ch.setUint32(16, crc, true);
        ch.setUint32(20, db.length, true); ch.setUint32(24, db.length, true); ch.setUint16(28, nb.length, true);
        ch.setUint32(42, off, true);
        cds.push(new Uint8Array(ch.buffer), nb);
        off += 30 + nb.length + db.length;
    }
    const cdSize = cds.reduce((s, x) => s + x.length, 0), end = new DataView(new ArrayBuffer(22));
    end.setUint32(0, 0x06054b50, true); end.setUint16(8, files.length, true); end.setUint16(10, files.length, true);
    end.setUint32(12, cdSize, true); end.setUint32(16, off, true);
    return new Blob([...parts, ...cds, new Uint8Array(end.buffer)], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
}
function xlWorkbook(sheets) {
    let over = '', wb = '', rels = '', dn = '';
    const files = [];
    sheets.forEach((sh, i) => {
        const n = i + 1, q = "'" + sh.name.replace(/'/g, "''") + "'", o = sh.opt || {};
        over += '<Override PartName="/xl/worksheets/sheet' + n + '.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>';
        wb += '<sheet name="' + xlEsc(sh.name) + '" sheetId="' + n + '" r:id="rId' + n + '"/>';
        rels += '<Relationship Id="rId' + n + '" Type="' + XL_REL + '/worksheet" Target="worksheets/sheet' + n + '.xml"/>';
        const m = /^([A-Z]+)(\d+):([A-Z]+)(\d+)$/.exec(o.filter || '');
        if (m) dn += '<definedName name="_xlnm._FilterDatabase" localSheetId="' + i + '" hidden="1">' + xlEsc(q + '!$' + m[1] + '$' + m[2] + ':$' + m[3] + '$' + m[4]) + '</definedName>';
        if (o.header) dn += '<definedName name="_xlnm.Print_Titles" localSheetId="' + i + '">' + xlEsc(q + '!$' + o.header + ':$' + o.header) + '</definedName>';
        files.push({ name: 'xl/worksheets/sheet' + n + '.xml', data: xlSheetXml(sh.rows, sh.widths, o) });
    });
    rels += '<Relationship Id="rId' + (sheets.length + 1) + '" Type="' + XL_REL + '/styles" Target="styles.xml"/>';
    return xlZip([
        { name: '[Content_Types].xml', data: XL_HEAD + '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types"><Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/><Default Extension="xml" ContentType="application/xml"/><Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>' + over + '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/></Types>' },
        { name: '_rels/.rels', data: XL_HEAD + '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships"><Relationship Id="rId1" Type="' + XL_REL + '/officeDocument" Target="xl/workbook.xml"/></Relationships>' },
        { name: 'xl/workbook.xml', data: XL_HEAD + '<workbook xmlns="' + XL_NS + '" xmlns:r="' + XL_REL + '"><sheets>' + wb + '</sheets>' + (dn ? '<definedNames>' + dn + '</definedNames>' : '') + '<calcPr fullCalcOnLoad="1"/></workbook>' },
        { name: 'xl/_rels/workbook.xml.rels', data: XL_HEAD + '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">' + rels + '</Relationships>' },
        { name: 'xl/styles.xml', data: XL_STYLES },
        ...files
    ]);
}

// Mengambil data dari API yang sama dengan tampilan halaman, lalu menyusun semua sheet.
async function buildFinanceXlsx() {
    await ensureCoa();
    const range = jrRange(), asOf = range.to || todayIso(), accs = cashAccounts();
    const res = await Promise.all([
        api('get_trial_balance', range, 'GET'),
        api('get_trial_balance', { from: '', to: asOf }, 'GET'),
        api('get_journals', range, 'GET'),
        api('get_ledger_all', range, 'GET'),
        ...accs.map(a => api('get_ledger', { kode: a.kode_akun, ...range }, 'GET'))
    ]);
    const bad = res.find(r => !r.success);
    if (bad) return { error: bad.message || 'Gagal memuat data laporan' };
    const [pl, bs, jr, lg] = res, cashLg = res.slice(4);

    const per = (range.from || range.to) ? (range.from ? dateFmt(range.from) : 'awal') + ' - ' + (range.to ? dateFmt(range.to) : 'sekarang') : 'Semua periode';
    const dibuat = 'dibuat ' + dateFmt(todayIso());
    const sum = a => a.reduce((s, x) => s + x.v, 0);
    const tbRows = r => r.rows.map(x => ({ ...x, d: Number(x.debit), k: Number(x.credit) })).filter(x => x.d || x.k);
    const HT = { 1: 26, 3: 8, 4: 22 };
    const start = (judul, subKet, cols) => [[X.t('FreshFold Laundry', 1)], [X.t(judul + ' - ' + subKet + ' - ' + dibuat, 2)], [], cols.map(c => X.t(c[0], c[1] ? 4 : 3))];
    const sheets = [];

    // 1. Laba Rugi
    {
        const rows = tbRows(pl);
        const pend = rows.filter(x => x.kategori === 'Pendapatan').map(x => ({ ...x, v: x.k - x.d }));
        const beb = rows.filter(x => x.kategori === 'Beban').map(x => ({ ...x, v: x.d - x.k }));
        const r = start('Laporan Laba Rugi', per, [['Kode'], ['Akun'], ['Jumlah (Rp)', 1]]);
        const block = (title, arr, st, label) => {
            r.push([X.t(title, 12), X.e(12), X.e(12)]);
            const a = r.length + 1;
            arr.forEach(x => r.push([X.t(x.kode_akun), X.t(x.nama_akun), X.n(x.v, st)]));
            if (!arr.length) r.push([X.t('Tidak ada'), X.e(), X.e()]);
            const b = r.length;
            r.push([X.e(10), X.t(label, 10), X.f('SUM(C' + a + ':C' + b + ')', sum(arr), 11)]);
            return r.length;
        };
        const tp = block('PENDAPATAN', pend, 7, 'Total Pendapatan');
        const tb = block('BEBAN', beb, 8, 'Total Beban');
        const net = sum(pend) - sum(beb);
        r.push([X.e(12), X.t(net >= 0 ? 'LABA BERSIH' : 'RUGI BERSIH', 12), X.f('C' + tp + '-C' + tb, net, 13)]);
        sheets.push({ name: 'Laba Rugi', rows: r, widths: [14, 44, 22], opt: { header: 4, heights: HT } });
    }

    // 2. Neraca (akumulatif sampai tanggal akhir)
    {
        const rows = tbRows(bs);
        const fixedRe = /mesin|peralatan|kendaraan|bangunan|tanah|inventaris|akumulasi/i;
        const dr = x => ({ ...x, v: x.d - x.k }), cr = x => ({ ...x, v: x.k - x.d });
        const aset = rows.filter(x => x.kategori === 'Aset').map(dr);
        const asetLancar = aset.filter(x => !fixedRe.test(x.nama_akun)), asetTetap = aset.filter(x => fixedRe.test(x.nama_akun));
        const kewP = rows.filter(x => x.kategori === 'Kewajiban' && /^2-1/.test(x.kode_akun)).map(cr);
        const kewJ = rows.filter(x => x.kategori === 'Kewajiban' && !/^2-1/.test(x.kode_akun)).map(cr);
        const pendTot = rows.filter(x => x.kategori === 'Pendapatan').reduce((s, x) => s + x.k - x.d, 0);
        const bebTot = rows.filter(x => x.kategori === 'Beban').reduce((s, x) => s + x.d - x.k, 0);
        const laba = pendTot - bebTot;
        const eku = [...rows.filter(x => x.kategori === 'Ekuitas').map(cr), { kode_akun: '', nama_akun: laba >= 0 ? 'Laba Berjalan' : 'Rugi Berjalan', v: laba }];
        const r = start('Neraca', 'per ' + dateFmt(asOf), [['Kode'], ['Akun'], ['Jumlah (Rp)', 1]]);
        const grp = (title, arr) => {
            if (!arr.length) return null;
            r.push([X.t(title, 12), X.e(12), X.e(12)]);
            const a = r.length + 1;
            arr.forEach(x => r.push([X.t(x.kode_akun), X.t(x.nama_akun), X.n(x.v, 9)]));
            const b = r.length;
            r.push([X.e(10), X.t('Jumlah ' + title, 10), X.f('SUM(C' + a + ':C' + b + ')', sum(arr), 11)]);
            return r.length;
        };
        const refs = a => a.filter(Boolean).map(n => 'C' + n).join('+') || '0';
        r.push([X.t('ASET', 12), X.e(12), X.e(12)]);
        const g1 = grp('Aset Lancar', asetLancar), g2 = grp('Aset Tetap (neto)', asetTetap);
        const totAset = sum(aset);
        r.push([X.e(12), X.t('TOTAL ASET', 12), X.f(refs([g1, g2]), totAset, 13)]);
        const rowAset = r.length;
        r.push([X.t('KEWAJIBAN DAN EKUITAS', 12), X.e(12), X.e(12)]);
        const g3 = grp('Kewajiban Jangka Pendek', kewP), g4 = grp('Kewajiban Jangka Panjang', kewJ), g5 = grp('Ekuitas', eku);
        const totKe = sum(kewP) + sum(kewJ) + sum(eku);
        r.push([X.e(12), X.t('TOTAL KEWAJIBAN DAN EKUITAS', 12), X.f(refs([g3, g4, g5]), totKe, 13)]);
        const selisih = Math.round((totAset - totKe) * 100) / 100;
        r.push([X.e(5), X.t(selisih === 0 ? 'Seimbang (aset = kewajiban + ekuitas)' : 'TIDAK SEIMBANG, selisih ' + xlNum(Math.abs(selisih)), 5), X.f('C' + rowAset + '-C' + r.length, selisih, 9)]);
        sheets.push({ name: 'Neraca', rows: r, widths: [14, 44, 22], opt: { header: 4, heights: HT } });
    }

    // 3. Jurnal Umum (datar, satu baris per akun, siap difilter)
    {
        const js = jr.journals.slice().sort((a, b) => String(a.journal_date).localeCompare(String(b.journal_date)) || a.id - b.id);
        const r = start('Jurnal Umum', per, [['Tanggal'], ['No. Bukti'], ['Jenis'], ['Keterangan'], ['Akun'], ['Debit (Rp)', 1], ['Kredit (Rp)', 1]]);
        js.forEach(j => (j.lines || []).forEach(l => r.push([
            X.d(j.journal_date), X.t('JU-' + String(j.id).padStart(4, '0')), X.t(j.ref_type ? 'Otomatis' : 'Manual'), X.t(j.description, 14),
            X.t(l.kode_akun + ' - ' + (l.nama_akun || '')),
            Number(l.debit) ? X.n(l.debit) : X.e(), Number(l.credit) ? X.n(l.credit) : X.e()
        ])));
        if (r.length === 4) r.push([X.t('Belum ada jurnal pada periode ini'), ...Array(6).fill(0).map(() => X.e())]);
        const last = r.length;
        let td = 0, tk = 0;
        js.forEach(j => (j.lines || []).forEach(l => { td += Number(l.debit); tk += Number(l.credit); }));
        r.push([X.e(10), X.e(10), X.e(10), X.e(10), X.t('TOTAL', 10), X.f('SUM(F5:F' + last + ')', td, 11), X.f('SUM(G5:G' + last + ')', tk, 11)]);
        sheets.push({ name: 'Jurnal Umum', rows: r, widths: [12, 12, 11, 42, 34, 18, 18], opt: { header: 4, heights: HT, filter: 'A4:G' + last, landscape: true } });
    }

    // 4. Buku Besar (semua akun yang punya mutasi/saldo awal)
    {
        const r = start('Buku Besar', per, [['Tanggal'], ['Keterangan'], ['Ref'], ['Debit (Rp)', 1], ['Kredit (Rp)', 1], ['Saldo Debit (Rp)', 1], ['Saldo Kredit (Rp)', 1]]);
        const ledgers = lg.ledgers || [];
        const saldo = (n, normal, st = 9) => {
            n = Math.round(n * 100) / 100;
            if (!n) return normal === 'Kredit' ? [X.e(), X.n(0, st)] : [X.n(0, st), X.e()];
            return [n > 0 ? X.n(n, st) : X.e(), n < 0 ? X.n(-n, st) : X.e()];
        };
        ledgers.forEach(L => {
            const a = L.account || {};
            r.push([X.t(a.kode_akun + ' - ' + a.nama_akun + ' (' + a.kategori + ', saldo normal ' + a.saldo_normal + ')', 12), ...Array(6).fill(0).map(() => X.e(12))]);
            let net = Number(L.opening) || 0, td = 0, tk = 0;
            if (Math.abs(net) > 0.004) r.push([range.from ? X.d(range.from) : X.e(), X.t('Saldo awal'), X.e(), X.e(), X.e(), ...saldo(net, a.saldo_normal)]);
            const a1 = r.length;
            (L.rows || []).forEach(x => {
                const d = Number(x.debit), k = Number(x.credit);
                td += d; tk += k; net += d - k;
                r.push([X.d(x.journal_date), X.t(x.description, 14), X.t('JU-' + String(x.journal_id).padStart(4, '0')),
                    d ? X.n(d, 7) : X.e(), k ? X.n(k, 8) : X.e(), ...saldo(net, a.saldo_normal)]);
            });
            const b1 = r.length;
            r.push([X.e(10), X.t('Jumlah mutasi', 10), X.e(10), X.f('SUM(D' + a1 + ':D' + b1 + ')', td, 11), X.f('SUM(E' + a1 + ':E' + b1 + ')', tk, 11), X.e(10), X.e(10)]);
            const [sd, sk] = saldo(net, a.saldo_normal, 13);
            r.push([X.e(12), X.t('Saldo akhir', 12), X.e(12), X.e(12), X.e(12), sd.k === 'e' ? X.e(12) : sd, sk.k === 'e' ? X.e(12) : sk]);
            r.push([]);
        });
        if (!ledgers.length) r.push([X.t('Belum ada mutasi pada periode ini'), ...Array(6).fill(0).map(() => X.e())]);
        sheets.push({ name: 'Buku Besar', rows: r, widths: [12, 42, 11, 17, 17, 18, 18], opt: { header: 4, heights: HT, landscape: true } });
    }

    // 5. Mutasi Kas & Bank
    {
        let opening = 0; const tx = [];
        accs.forEach((a, i) => { opening += Number(cashLg[i].opening) || 0; (cashLg[i].rows || []).forEach(x => tx.push({ ...x, acc: a.nama_akun })); });
        tx.sort((x, y) => String(x.journal_date).localeCompare(String(y.journal_date)));
        const r = start('Mutasi Kas & Bank', per, [['Tanggal'], ['Keterangan'], ['Akun'], ['Masuk (Rp)', 1], ['Keluar (Rp)', 1], ['Saldo (Rp)', 1]]);
        r.push([X.e(), X.t('Saldo awal'), X.e(), X.e(), X.e(), X.n(opening, 9)]);
        let bal = opening, tin = 0, tout = 0;
        tx.forEach(x => {
            const i = Number(x.debit), o = Number(x.credit);
            tin += i; tout += o; bal += i - o;
            r.push([X.d(x.journal_date), X.t(x.description, 14), X.t(x.acc), i ? X.n(i, 7) : X.e(), o ? X.n(o, 8) : X.e(), X.n(bal, 9)]);
        });
        const last = r.length;
        r.push([X.e(10), X.t('TOTAL / SALDO AKHIR', 10), X.e(10), X.f('SUM(D5:D' + last + ')', tin, 11), X.f('SUM(E5:E' + last + ')', tout, 11), X.f('F5+D' + (last + 1) + '-E' + (last + 1), bal, 11)]);
        sheets.push({ name: 'Mutasi Kas', rows: r, widths: [12, 44, 16, 17, 17, 18], opt: { header: 4, heights: HT, filter: 'A4:F' + last, landscape: true } });
    }

    const nama = 'Laporan-Keuangan-FreshFold_' + (range.from || 'awal') + '_sd_' + (range.to || asOf) + '.xlsx';
    return { blob: xlWorkbook(sheets), name: nama };
}

async function exportJournalExcel() {
    toast('Menyiapkan file Excel...');
    const out = await buildFinanceXlsx();
    if (out.error) { toast(out.error); return; }
    const a = document.createElement('a');
    a.href = URL.createObjectURL(out.blob);
    a.download = out.name;
    document.body.appendChild(a); a.click(); a.remove();
    setTimeout(() => URL.revokeObjectURL(a.href), 4000);
    toast('Excel berhasil diunduh');
}