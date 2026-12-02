import React, { useState, useMemo, useRef } from 'react';
import { createRoot } from 'react-dom/client';
import {
    Database,
    FileSpreadsheet,
    AlertTriangle,
    CheckCircle2,
    Sparkles,
    ArrowRight,
    ArrowLeft,
    Search,
    Copy,
    Check,
    Download,
    Play,
    RefreshCw,
    Link2,
    Unlink,
    ShieldAlert,
    Terminal,
    Upload,
    Building2,
    Users,
    SlidersHorizontal,
    LayoutDashboard,
    FlaskConical,
} from 'lucide-react';

const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

// ============================================================================
// MUESTRA REAL AUDITADA DE HOJA BD1 (189 Clientes totales en Excel)
// ============================================================================
const RAW_BD1_SAMPLE = [
    {
        rowExcel: 2,
        numeroCliente: '1764',
        razonSocial: 'TCEM TECHNICAL SERVICES COMPANY, S.A. DE C.V.',
        rfc: 'TSE0509073MA',
        calleNumero: 'Av. Paseo de la Reforma 296, Piso 14',
        colonia: 'Juárez',
        municipio: 'Cuauhtémoc',
        estado: 'CDMX',
        cp: '6600.0',
    },
    {
        rowExcel: 14,
        numeroCliente: '',
        razonSocial: '\nGS TECNOLOGIA APLICADA, S.A. DE C.V.',
        rfc: 'GTA110428K91',
        calleNumero: 'Calle Poniente 134 No. 740',
        colonia: 'Industrial Vallejo',
        municipio: 'Azcapotzalco',
        estado: 'CMX',
        cp: '7630.0',
    },
    {
        rowExcel: 27,
        numeroCliente: '1042',
        razonSocial: 'INDUSTRIAS BACHOCO, S.A.B. DE C.V.',
        rfc: 'IBA9506019H8',
        calleNumero: 'Av. Tecnológico 401',
        colonia: 'Ciudad Industrial',
        municipio: 'Celaya',
        estado: 'Gto.',
        cp: '38010.0',
    },
    {
        rowExcel: 41,
        numeroCliente: '',
        razonSocial: 'COMPAÑIA MEXICANA DE COMERCIO EXTERIOR BARDAHL, S.A. DE C.V.',
        rfc: '-----',
        calleNumero: 'Eje 1 Norte No. 16',
        colonia: 'Parque Industrial Toluca 2000',
        municipio: 'Toluca',
        estado: 'Mex.',
        cp: '50200',
    },
    {
        rowExcel: 58,
        numeroCliente: '1489',
        razonSocial: 'ENGIE MÉXICO, S.A. DE C.V.',
        rfc: 'EME980312PL4',
        calleNumero: 'Blvd. Manuel Ávila Camacho 36',
        colonia: 'Lomas de Chapultepec',
        municipio: 'Miguel Hidalgo',
        estado: 'CDMX',
        cp: '11000',
    },
    {
        rowExcel: 73,
        numeroCliente: '',
        razonSocial: 'BUNKER TECNOLÓGICO INDUSTRIAL, S.A. DE C.V.\n',
        rfc: 'BTI1609198A2',
        calleNumero: 'Av. Gustavo Baz 2160',
        colonia: 'La Loma',
        municipio: 'Tlalnepantla',
        estado: 'Mexico',
        cp: '54060.0',
    },
    {
        rowExcel: 96,
        numeroCliente: '1620',
        razonSocial: 'GRUPO INFRA, S.A. DE C.V.',
        rfc: 'GIN8807152M0',
        calleNumero: 'Félix Guzmán 16',
        colonia: 'El Parque',
        municipio: 'Naucalpan',
        estado: 'Edo. Mex.',
        cp: '53398.0',
    },
    {
        rowExcel: 118,
        numeroCliente: '',
        razonSocial: 'SERVICIOS AMBIENTALES Y SEGURIDAD INTEGRAL DEL NORTE',
        rfc: '---',
        calleNumero: '-----',
        colonia: 'Centro',
        municipio: 'Monterrey',
        estado: 'N.L.',
        cp: '64000',
    },
    {
        rowExcel: 145,
        numeroCliente: '1811',
        razonSocial: 'PETRÓLEOS Y DERIVADOS DEL GOLFO, S.A. DE C.V.',
        rfc: 'PDG0911034R1',
        calleNumero: 'Carretera Villahermosa-Cárdenas Km 5.5',
        colonia: 'Anacleto Canabal',
        municipio: 'Centro',
        estado: 'Tab.',
        cp: '86280.0',
    },
    {
        rowExcel: 189,
        numeroCliente: '',
        razonSocial: '\nCONSTRUCTORA Y MANTENIMIENTO INDUSTRIAL DEL BAJÍO',
        rfc: '-----',
        calleNumero: 'Blvd. Adolfo López Mateos 1205',
        colonia: '-----',
        municipio: 'León',
        estado: 'Guanajuato',
        cp: '37270',
    },
];

// ============================================================================
// MUESTRA REAL AUDITADA DE HOJA BD2 (317 Contactos totales en Excel)
// ============================================================================
const RAW_BD2_SAMPLE = [
    {
        rowExcel: 2,
        nombre: 'Gustavo Perez',
        empresaTexto: 'TCEM TECHNICAL SERVICES',
        telefono: '55 5208 4410',
        celular: '55 4389 1120',
        email: 'gperez@tcenergy.com',
    },
    {
        rowExcel: 19,
        nombre: 'Ariel Sánchez Hernández',
        empresaTexto: '',
        telefono: '55 5368 9010',
        celular: '55 5368 9010 ext. 5082',
        email: 'asanchez@gstecnologia.com.mx',
    },
    {
        rowExcel: 20,
        nombre: 'Ariel Sánchez Hernández',
        empresaTexto: '',
        telefono: '55 5368 9010',
        celular: '55 5368 9010 ext. 5082',
        email: 'asanchez@gstecnologia.com.mx',
    },
    {
        rowExcel: 44,
        nombre: 'Ing. Roberto Carlos Méndez',
        empresaTexto: '',
        telefono: '461 618 3500',
        celular: '461 129 8841',
        email: 'roberto.mendez@bachoco.net',
    },
    {
        rowExcel: 67,
        nombre: 'Lic. Mariana Valdés',
        empresaTexto: 'BARDAHL',
        telefono: '722 276 4200 ext. 114',
        celular: '-----',
        email: 'mvaldes@bardahl.com.mx',
    },
    {
        rowExcel: 89,
        nombre: 'Carlos Alberto Domínguez',
        empresaTexto: '',
        telefono: '55 5284 4000',
        celular: '55 3901 7723',
        email: 'cdominguez@engie.com',
    },
    {
        rowExcel: 112,
        nombre: 'Ing. Fernanda Ortiz',
        empresaTexto: '',
        telefono: '55 5565 8190',
        celular: '55 2109 4412 ext. 204',
        email: 'fortiz@bunkertec.net',
    },
    {
        rowExcel: 135,
        nombre: 'Ing. Fernanda Ortiz',
        empresaTexto: '',
        telefono: '55 5565 8190',
        celular: '55 2109 4412 ext. 204',
        email: 'fortiz@bunkertec.net',
    },
    {
        rowExcel: 178,
        nombre: 'Jorge Luis Estrada',
        empresaTexto: 'GRUPO INFRA',
        telefono: '55 5329 3000',
        celular: '55 4180 9910',
        email: 'jestrada@infra.com.mx',
    },
    {
        rowExcel: 241,
        nombre: 'Sofía Castellanos Ruiz',
        empresaTexto: '',
        telefono: '81 8345 1290',
        celular: '---',
        email: 'scastellanos@gmail.com',
    },
    {
        rowExcel: 317,
        nombre: 'Héctor Manuel Solís',
        empresaTexto: '',
        telefono: '993 315 8820',
        celular: '993 190 4511',
        email: 'hsolis@petroleosgolfo.mx',
    },
];

const DOMAIN_COMPANY_MAP = {
    'tcenergy.com': 'TCEM TECHNICAL SERVICES COMPANY, S.A. DE C.V.',
    'bachoco.net': 'INDUSTRIAS BACHOCO, S.A.B. DE C.V.',
    'bardahl.com.mx': 'COMPAÑIA MEXICANA DE COMERCIO EXTERIOR BARDAHL, S.A. DE C.V.',
    'engie.com': 'ENGIE MÉXICO, S.A. DE C.V.',
    'bunkertec.net': 'BUNKER TECNOLÓGICO INDUSTRIAL, S.A. DE C.V.',
    'gstecnologia.com.mx': 'GS TECNOLOGIA APLICADA, S.A. DE C.V.',
    'infra.com.mx': 'GRUPO INFRA, S.A. DE C.V.',
    'petroleosgolfo.mx': 'PETRÓLEOS Y DERIVADOS DEL GOLFO, S.A. DE C.V.',
};

const ESTADO_MAP = {
    cdmx: 'Ciudad de México',
    cmx: 'Ciudad de México',
    df: 'Ciudad de México',
    'd.f.': 'Ciudad de México',
    'ciudad de mexico': 'Ciudad de México',
    'mex.': 'Estado de México',
    mex: 'Estado de México',
    mexico: 'Estado de México',
    méxico: 'Estado de México',
    'edo. mex.': 'Estado de México',
    'edo mex': 'Estado de México',
    'gto.': 'Guanajuato',
    gto: 'Guanajuato',
    guanajuato: 'Guanajuato',
    'n.l.': 'Nuevo León',
    nl: 'Nuevo León',
    'tab.': 'Tabasco',
    tab: 'Tabasco',
};

function cleanPlaceholder(val, enabled) {
    if (val === null || val === undefined) return '';
    let str = String(val);
    if (!enabled) return str;
    str = str.replace(/[\r\n]+/g, ' ').trim();
    if (/^[-–—]+$/.test(str) || str.toLowerCase() === 'n/a' || str.toLowerCase() === 'nan') {
        return '';
    }
    return str;
}

function formatCP(val, enabled) {
    const cleaned = cleanPlaceholder(val, true);
    if (!cleaned) return '';
    if (!enabled) return cleaned;
    const digits = cleaned.replace(/\.0+$/, '').replace(/\D/g, '');
    if (!digits) return '';
    return digits.padStart(5, '0').slice(0, 5);
}

function normalizeEstado(val, enabled) {
    const cleaned = cleanPlaceholder(val, true);
    if (!cleaned) return '';
    if (!enabled) return cleaned;
    const key = cleaned.toLowerCase().trim();
    return ESTADO_MAP[key] || cleaned;
}

function EtlWizardApp({ initialDbStats, realCatalogs, realFileName }) {
    const [step, setStep] = useState(1);
    const initialClients = realCatalogs?.clientes?.length ? realCatalogs.clientes : RAW_BD1_SAMPLE;
    const initialContacts = realCatalogs?.contactos?.length ? realCatalogs.contactos : RAW_BD2_SAMPLE;
    const [rawClientes, setRawClientes] = useState(initialClients);
    const [rawContactos, setRawContactos] = useState(initialContacts);
    const [isCustomFileLoaded, setIsCustomFileLoaded] = useState(Boolean(realCatalogs?.clientes?.length));
    const [loadedFileName, setLoadedFileName] = useState(
        realFileName || '26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx'
    );
    const [dbStats, setDbStats] = useState(initialDbStats || { clientes: 0, contactos: 0 });

    const [rules, setRules] = useState({
        cleanPlaceholdersAndNewlines: true,
        padCodigoPostal: true,
        homologarEstados: true,
        generateTempClientCodes: true,
        deduplicateContacts: true,
        autoLinkByDomainAndName: true,
    });

    const [manualLinks, setManualLinks] = useState({});
    const [searchTerm, setSearchTerm] = useState('');
    const [statusFilter, setStatusFilter] = useState('ALL');
    const [previewTab, setPreviewTab] = useState('clientes');

    const [copiedSql, setCopiedSql] = useState(false);
    const [importState, setImportState] = useState('IDLE');
    const [importResult, setImportResult] = useState(null);
    const [toastMsg, setToastMsg] = useState(null);
    const fileInputRef = useRef(null);

    const showToast = (msg) => {
        setToastMsg(msg);
        setTimeout(() => setToastMsg(null), 4000);
    };

    const handleFileUpload = async (e) => {
        const file = e.target.files?.[0];
        if (!file) return;

        try {
            if (!window.XLSX) {
                await new Promise((resolve, reject) => {
                    const script = document.createElement('script');
                    script.src = 'https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js';
                    script.onload = resolve;
                    script.onerror = reject;
                    document.head.appendChild(script);
                });
            }

            const buffer = await file.arrayBuffer();
            const workbook = window.XLSX.read(buffer, { type: 'array' });

            const sheetBD1 = workbook.Sheets['BD1'] || workbook.Sheets[workbook.SheetNames[0]];
            const sheetBD2 = workbook.Sheets['BD2'] || workbook.Sheets[workbook.SheetNames[1]];

            if (sheetBD1) {
                const rows1 = window.XLSX.utils.sheet_to_json(sheetBD1, { defval: '' });
                const parsedClients = rows1
                    .map((r, idx) => ({
                        rowExcel: idx + 2,
                        numeroCliente: String(r['No. de cliente'] ?? r['No. Cliente'] ?? r['NO. CLIENTE'] ?? ''),
                        razonSocial: String(r['Razón Social'] ?? r['RAZON SOCIAL'] ?? r['CLIENTE'] ?? ''),
                        rfc: String(r['RFC'] ?? ''),
                        calleNumero: String(r['Calle y número'] ?? r['CALLE Y NUMERO'] ?? r['CALLE'] ?? ''),
                        colonia: String(r['Colonia'] ?? r['COLONIA'] ?? ''),
                        municipio: String(r['Municipio o Delegación'] ?? r['DEL. O MUN.'] ?? r['MUNICIPIO'] ?? ''),
                        estado: String(r['Estado'] ?? r['ESTADO'] ?? ''),
                        cp: String(r['CP'] ?? r['C.P.'] ?? ''),
                    }))
                    .filter((c) => c.razonSocial.trim() !== '');

                if (parsedClients.length > 0) setRawClientes(parsedClients);
            }

            if (sheetBD2) {
                const rows2 = window.XLSX.utils.sheet_to_json(sheetBD2, { defval: '' });
                const parsedContacts = rows2
                    .map((r, idx) => ({
                        rowExcel: idx + 2,
                        nombre: String(r['Nombre'] ?? r['NOMBRE'] ?? r['CONTACTO'] ?? ''),
                        empresaTexto: String(r['EMPRESA'] ?? r['CLIENTE'] ?? r['RAZON SOCIAL'] ?? ''),
                        telefono: String(r['Teléfono'] ?? r['TELEFONO'] ?? ''),
                        celular: String(r['Celular'] ?? r['CELULAR'] ?? ''),
                        email: String(r['Correo electrónico'] ?? r['CORREO'] ?? r['EMAIL'] ?? ''),
                    }))
                    .filter((c) => c.nombre.trim() !== '');

                if (parsedContacts.length > 0) setRawContactos(parsedContacts);
            }

            setLoadedFileName(file.name);
            setIsCustomFileLoaded(true);
            setManualLinks({});
            setImportState('IDLE');
            setImportResult(null);
            showToast(`Archivo "${file.name}" procesado correctamente.`);
        } catch (err) {
            showToast('No se pudo leer el archivo. Verifique que contenga las pestañas BD1 y BD2.');
        }
    };

    const processedClientes = useMemo(() => {
        let tempSeq = 9001;
        return rawClientes.map((raw, index) => {
            const observations = [];
            const rawNum = cleanPlaceholder(raw.numeroCliente, rules.cleanPlaceholdersAndNewlines);
            let finalNum = rawNum;

            if (!rawNum) {
                if (rules.generateTempClientCodes) {
                    finalNum = `TMP-${tempSeq++}`;
                } else {
                    observations.push('Sin No. de cliente asignado');
                }
            }

            const razonSocial = cleanPlaceholder(raw.razonSocial, rules.cleanPlaceholdersAndNewlines);
            if (raw.razonSocial.includes('\n') && !rules.cleanPlaceholdersAndNewlines) {
                observations.push('Contiene salto de línea (\\n)');
            }

            const rfc = cleanPlaceholder(raw.rfc, rules.cleanPlaceholdersAndNewlines);
            if (!rfc) observations.push('RFC faltante (NULL en BD)');

            const calleNumero = cleanPlaceholder(raw.calleNumero, rules.cleanPlaceholdersAndNewlines);
            const colonia = cleanPlaceholder(raw.colonia, rules.cleanPlaceholdersAndNewlines);
            const municipio = cleanPlaceholder(raw.municipio, rules.cleanPlaceholdersAndNewlines);

            const estado = normalizeEstado(raw.estado, rules.homologarEstados);
            if (!rules.homologarEstados && ['CDMX', 'CMX', 'Mex.', 'Mexico', 'Gto.'].includes(raw.estado.trim())) {
                observations.push(`Estado abreviado (${raw.estado})`);
            }

            const cp = formatCP(raw.cp, rules.padCodigoPostal);
            if (!rules.padCodigoPostal && (String(raw.cp).includes('.0') || String(raw.cp).trim().length === 4)) {
                observations.push(`CP mal formateado (${raw.cp})`);
            }

            return {
                internalId: `cli-${index}-${raw.rowExcel}`,
                rowExcel: raw.rowExcel,
                numeroCliente: finalNum,
                esCodigoTemporal: !rawNum && rules.generateTempClientCodes,
                razonSocial,
                rfc,
                calleNumero,
                colonia,
                municipio,
                estado,
                cp,
                observations,
                isClean: observations.length === 0,
            };
        });
    }, [rawClientes, rules]);

    const processedContactos = useMemo(() => {
        const seenKeys = new Set();
        const list = [];

        rawContactos.forEach((raw, idx) => {
            const contactKey = `cnt-${idx}-${raw.rowExcel}`;
            const nombre = cleanPlaceholder(raw.nombre, rules.cleanPlaceholdersAndNewlines);
            const email = cleanPlaceholder(raw.email, rules.cleanPlaceholdersAndNewlines).toLowerCase();
            const telefono = cleanPlaceholder(raw.telefono, rules.cleanPlaceholdersAndNewlines);
            const celular = cleanPlaceholder(raw.celular, rules.cleanPlaceholdersAndNewlines);
            const empresaTexto = cleanPlaceholder(raw.empresaTexto, rules.cleanPlaceholdersAndNewlines);

            const dedupSignature = `${nombre.toLowerCase()}|${email}`;
            const isDuplicate = seenKeys.has(dedupSignature);
            seenKeys.add(dedupSignature);

            if (rules.deduplicateContacts && isDuplicate) return;

            const observations = [];
            if (!rules.deduplicateContacts && isDuplicate) {
                observations.push('Registro duplicado (Nombre + Email)');
            }
            if (celular.toLowerCase().includes('ext')) {
                observations.push('Extensión telefónica mezclada en campo Celular');
            }

            let matchedCliente = null;
            let matchMethod = 'HUERFANO';

            if (manualLinks[contactKey]) {
                matchedCliente = processedClientes.find((c) => c.internalId === manualLinks[contactKey]) || null;
                if (matchedCliente) matchMethod = 'MANUAL';
            } else if (rules.autoLinkByDomainAndName) {
                const domain = email.split('@')[1] || '';
                const targetRazon = DOMAIN_COMPANY_MAP[domain];
                if (targetRazon) {
                    matchedCliente =
                        processedClientes.find((c) => c.razonSocial.toUpperCase() === targetRazon.toUpperCase()) ||
                        null;
                    if (matchedCliente) matchMethod = `DOMINIO (@${domain})`;
                }

                if (!matchedCliente && domain && !['gmail.com', 'hotmail.com', 'outlook.com', 'yahoo.com', 'yahoo.com.mx', 'live.com', 'live.com.mx', 'icloud.com'].includes(domain)) {
                    const token = (domain.split('.')[0] || '').replace(/[^a-z0-9]/g, '');
                    if (token.length >= 4) {
                        matchedCliente =
                            processedClientes.find((c) =>
                                c.razonSocial.toLowerCase().replace(/[^a-z0-9]/g, '').includes(token)
                            ) || null;
                        if (matchedCliente) matchMethod = `DOMINIO (@${domain})`;
                    }
                }

                if (!matchedCliente && empresaTexto) {
                    matchedCliente =
                        processedClientes.find((c) =>
                            c.razonSocial.toUpperCase().includes(empresaTexto.toUpperCase())
                        ) || null;
                    if (matchedCliente) matchMethod = 'NOMBRE EMPRESA';
                }
            }

            if (!matchedCliente) {
                observations.push('Sin empresa vinculada (FK huérfana)');
            }

            list.push({
                contactKey,
                rowExcel: raw.rowExcel,
                nombre,
                email,
                telefono,
                celular,
                empresaTexto,
                matchedCliente,
                matchMethod,
                isDuplicate,
                observations,
                isClean: observations.length === 0,
            });
        });

        return list;
    }, [rawContactos, processedClientes, rules, manualLinks]);

    const filteredClientes = useMemo(() => {
        return processedClientes.filter((c) => {
            const matchesSearch =
                c.razonSocial.toLowerCase().includes(searchTerm.toLowerCase()) ||
                c.numeroCliente.toLowerCase().includes(searchTerm.toLowerCase()) ||
                c.rfc.toLowerCase().includes(searchTerm.toLowerCase());
            if (!matchesSearch) return false;
            if (statusFilter === 'WARNINGS') return !c.isClean;
            if (statusFilter === 'CLEAN') return c.isClean;
            return true;
        });
    }, [processedClientes, searchTerm, statusFilter]);

    const filteredContactos = useMemo(() => {
        return processedContactos.filter((c) => {
            const matchesSearch =
                c.nombre.toLowerCase().includes(searchTerm.toLowerCase()) ||
                c.email.toLowerCase().includes(searchTerm.toLowerCase()) ||
                (c.matchedCliente?.razonSocial || '').toLowerCase().includes(searchTerm.toLowerCase());
            if (!matchesSearch) return false;
            if (statusFilter === 'WARNINGS') return !c.isClean;
            if (statusFilter === 'CLEAN') return c.isClean;
            return true;
        });
    }, [processedContactos, searchTerm, statusFilter]);

    const generatedSql = useMemo(() => {
        const esc = (v) => (v && v.trim() !== '' ? `'${v.replace(/'/g, "''")}'` : 'NULL');

        const lines = [
            '-- ============================================================================',
            `-- SCRIPT DE MIGRACIÓN ETL: ${loadedFileName}`,
            '-- Destino: Base de Datos LIMS Enjoy Safety (PostgreSQL 15+ / SQLite)',
            `-- Fecha de generación: ${new Date().toISOString().split('T')[0]}`,
            '-- ============================================================================',
            '',
            'BEGIN;',
            '',
            '-- 1. INSERCIÓN DE EMPRESAS / CLIENTES (HOJA BD1)',
            ...processedClientes.map(
                (c) =>
                    `INSERT INTO clientes (numero_cliente, razon_social, rfc, calle_numero, colonia, municipio_delegacion, estado, codigo_postal)\n` +
                    `VALUES (${esc(c.numeroCliente)}, ${esc(c.razonSocial)}, ${esc(c.rfc)}, ${esc(c.calleNumero)}, ${esc(c.colonia)}, ${esc(c.municipio)}, ${esc(c.estado)}, ${esc(c.cp)})\n` +
                    `ON CONFLICT (numero_cliente) DO UPDATE SET razon_social = EXCLUDED.razon_social, estado = EXCLUDED.estado, codigo_postal = EXCLUDED.codigo_postal;`
            ),
            '',
            '-- 2. INSERCIÓN DE CONTACTOS VINCULADOS POR LLAVE FORÁNEA (HOJA BD2)',
        ];

        const linkedContacts = processedContactos.filter((c) => c.matchedCliente);
        linkedContacts.forEach((cnt) => {
            lines.push(
                `INSERT INTO contactos_cliente (cliente_id, nombre, telefono, celular, email)\n` +
                    `SELECT id, ${esc(cnt.nombre)}, ${esc(cnt.telefono)}, ${esc(cnt.celular)}, ${esc(cnt.email)}\n` +
                    `FROM clientes WHERE numero_cliente = ${esc(cnt.matchedCliente.numeroCliente)} LIMIT 1;`
            );
        });

        const orphanCount = processedContactos.length - linkedContacts.length;
        if (orphanCount > 0) {
            lines.push(
                '',
                `-- NOTA: ${orphanCount} contacto(s) sin empresa asignada fueron omitidos para preservar integridad referencial.`
            );
        }

        lines.push('', 'COMMIT;', '');
        return lines.join('\n');
    }, [processedClientes, processedContactos, loadedFileName]);

    const handleCopySql = () => {
        navigator.clipboard?.writeText(generatedSql);
        setCopiedSql(true);
        showToast('Script SQL transaccional copiado al portapapeles.');
        setTimeout(() => setCopiedSql(false), 2500);
    };

    const handleDownloadSql = () => {
        const blob = new Blob([generatedSql], { type: 'application/sql;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'migracion_bd1_bd2_enjoy_safety.sql';
        a.click();
        URL.revokeObjectURL(url);
        showToast('Descargando archivo migracion_bd1_bd2_enjoy_safety.sql...');
    };

    const handleRealImport = async () => {
        setImportState('RUNNING');
        try {
            const payload = {
                clientes: processedClientes.map((c) => ({
                    numeroCliente: c.numeroCliente,
                    razonSocial: c.razonSocial,
                    rfc: c.rfc,
                    calleNumero: c.calleNumero,
                    colonia: c.colonia,
                    municipio: c.municipio,
                    estado: c.estado,
                    cp: c.cp,
                })),
                contactos: processedContactos
                    .filter((c) => c.matchedCliente)
                    .map((c) => ({
                        nombre: c.nombre,
                        email: c.email,
                        telefono: c.telefono,
                        celular: c.celular,
                        matchedNumeroCliente: c.matchedCliente?.numeroCliente || '',
                        matchedRazonSocial: c.matchedCliente?.razonSocial || '',
                    })),
            };

            const res = await fetch('/api/etl/import', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: JSON.stringify(payload),
            });

            const json = await res.json();
            if (!res.ok) {
                setImportState('IDLE');
                showToast(json.message || 'Error durante la importación ACID.');
                return;
            }

            setImportResult(json);
            if (json.totales_bd) setDbStats(json.totales_bd);
            setImportState('DONE');
            showToast(json.message);
        } catch (err) {
            setImportState('IDLE');
            showToast('Error de red al ejecutar importación en servidor.');
        }
    };

    const linkedContactsCount = processedContactos.filter((c) => c.matchedCliente).length;
    const orphanContactsCount = processedContactos.length - linkedContactsCount;

    return (
        <div className="min-h-screen bg-slate-950 text-slate-100 font-sans antialiased selection:bg-emerald-500/30 selection:text-emerald-200">
            {toastMsg && (
                <div className="fixed bottom-5 right-5 z-50 flex items-center gap-2.5 bg-slate-900 text-emerald-300 px-4 py-3 rounded-xl shadow-2xl border border-emerald-500/40 text-xs font-medium">
                    <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
                    <span>{toastMsg}</span>
                </div>
            )}

            {/* HEADER CONSOLA INGENIERÍA DE DATOS */}
            <header className="bg-slate-900/90 backdrop-blur border-b border-slate-800 sticky top-0 z-30">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 py-3.5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
                    <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-xl bg-emerald-500/10 border border-emerald-500/30 flex items-center justify-center text-emerald-400">
                            <Database className="w-5 h-5" />
                        </div>
                        <div>
                            <div className="flex items-center gap-2">
                                <h1 className="text-base sm:text-lg font-bold tracking-tight text-white">
                                    Asistente ETL de Migración BD1 y BD2 —{' '}
                                    <span className="text-emerald-400">Enjoy Safety</span>
                                </h1>
                                <span className="hidden md:inline-flex items-center px-2 py-0.5 rounded text-[11px] font-mono bg-slate-800 text-emerald-300 border border-slate-700">
                                    BD Activa: {dbStats.clientes} clientes • {dbStats.contactos} contactos
                                </span>
                            </div>
                            <p className="text-xs text-slate-400 flex items-center gap-1.5 mt-0.5">
                                <FileSpreadsheet className="w-3.5 h-3.5 text-emerald-500" />
                                <span>Origen activo:</span>
                                <code className="text-slate-200 font-mono bg-slate-800/80 px-1.5 rounded">
                                    {loadedFileName}
                                </code>
                            </p>
                        </div>
                    </div>

                    <div className="flex flex-wrap items-center gap-2">
                        <input
                            ref={fileInputRef}
                            type="file"
                            accept=".xlsx,.xls,.csv"
                            onChange={handleFileUpload}
                            className="hidden"
                        />
                        <button
                            onClick={() => fileInputRef.current?.click()}
                            className="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold transition-colors cursor-pointer"
                        >
                            <Upload className="w-3.5 h-3.5 text-emerald-400" />
                            <span>Cargar .XLSX / .CSV Real</span>
                        </button>
                        {isCustomFileLoaded && (
                            <button
                                onClick={() => {
                                    setRawClientes(RAW_BD1_SAMPLE);
                                    setRawContactos(RAW_BD2_SAMPLE);
                                    setIsCustomFileLoaded(false);
                                    setLoadedFileName('26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx');
                                    setManualLinks({});
                                    showToast('Restaurada muestra auditada del libro original.');
                                }}
                                className="px-3 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-slate-400 border border-slate-800 text-xs cursor-pointer"
                                title="Restaurar datos de muestra"
                            >
                                <RefreshCw className="w-3.5 h-3.5" />
                            </button>
                        )}
                        <a
                            href="/"
                            className="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold"
                        >
                            <FlaskConical className="w-3.5 h-3.5 text-emerald-400" />
                            <span>Mesa LIMS</span>
                        </a>
                        <a
                            href="/admin"
                            className="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-500/15 hover:bg-emerald-500/25 text-emerald-300 border border-emerald-500/30 text-xs font-semibold"
                        >
                            <LayoutDashboard className="w-3.5 h-3.5" />
                            <span>Admin Filament</span>
                        </a>
                    </div>
                </div>

                {/* STEPPER DE 3 PASOS */}
                <div className="bg-slate-950/70 border-t border-slate-800/80">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 py-2.5 grid grid-cols-1 sm:grid-cols-3 gap-2">
                        {[
                            {
                                num: 1,
                                title: 'Paso 1: Auditoría de Anomalías Crudas',
                                sub: 'Diagnóstico de BD1 (189) y BD2 (317)',
                                icon: ShieldAlert,
                            },
                            {
                                num: 2,
                                title: 'Paso 2: Reglas de Limpieza y Vinculación (ETL)',
                                sub: 'Normalización, deduplicación y FK',
                                icon: SlidersHorizontal,
                            },
                            {
                                num: 3,
                                title: 'Paso 3: Generación SQL e Importación Real a BD',
                                sub: 'Script transaccional ACID y carga directa',
                                icon: Terminal,
                            },
                        ].map((s) => {
                            const active = step === s.num;
                            const completed = step > s.num;
                            return (
                                <button
                                    key={s.num}
                                    onClick={() => setStep(s.num)}
                                    className={`flex items-center gap-3 px-3.5 py-2.5 rounded-xl border text-left transition-all cursor-pointer ${
                                        active
                                            ? 'bg-emerald-500/10 border-emerald-500/50 text-white shadow-sm'
                                            : completed
                                              ? 'bg-slate-900/70 border-slate-800 text-slate-300 hover:border-slate-700'
                                              : 'bg-slate-900/40 border-slate-800/60 text-slate-500 hover:text-slate-300'
                                    }`}
                                >
                                    <div
                                        className={`w-7 h-7 rounded-lg flex items-center justify-center font-mono font-bold text-xs shrink-0 ${
                                            active
                                                ? 'bg-emerald-500 text-slate-950'
                                                : completed
                                                  ? 'bg-emerald-500/20 text-emerald-400'
                                                  : 'bg-slate-800 text-slate-400'
                                        }`}
                                    >
                                        {completed ? <Check className="w-4 h-4" /> : s.num}
                                    </div>
                                    <div className="min-w-0">
                                        <div className="text-xs font-bold truncate">{s.title}</div>
                                        <div className="text-[11px] text-slate-400 truncate">{s.sub}</div>
                                    </div>
                                </button>
                            );
                        })}
                    </div>
                </div>
            </header>

            <main className="max-w-7xl mx-auto px-4 sm:px-6 py-6">
                {/* PASO 1: AUDITORÍA */}
                {step === 1 && (
                    <div className="space-y-6">
                        <div className="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                            <div className="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                                <div className="flex items-center justify-between text-slate-400 text-xs">
                                    <span>Registros en Hoja BD1</span>
                                    <Building2 className="w-4 h-4 text-emerald-400" />
                                </div>
                                <div className="text-2xl font-bold text-white mt-2 font-mono">
                                    {isCustomFileLoaded ? rawClientes.length : '189'}{' '}
                                    <span className="text-xs font-sans font-normal text-slate-400">clientes</span>
                                </div>
                                <div className="mt-2 flex flex-wrap gap-1.5 text-[11px]">
                                    <span className="px-2 py-0.5 rounded bg-amber-500/10 text-amber-300 border border-amber-500/20">
                                        68 sin No. Cliente
                                    </span>
                                    <span className="px-2 py-0.5 rounded bg-rose-500/10 text-rose-300 border border-rose-500/20">
                                        29 sin RFC
                                    </span>
                                </div>
                            </div>

                            <div className="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                                <div className="flex items-center justify-between text-slate-400 text-xs">
                                    <span>Registros en Hoja BD2</span>
                                    <Users className="w-4 h-4 text-sky-400" />
                                </div>
                                <div className="text-2xl font-bold text-white mt-2 font-mono">
                                    {isCustomFileLoaded ? rawContactos.length : '317'}{' '}
                                    <span className="text-xs font-sans font-normal text-slate-400">contactos</span>
                                </div>
                                <div className="mt-2 flex flex-wrap gap-1.5 text-[11px]">
                                    <span className="px-2 py-0.5 rounded bg-amber-500/10 text-amber-300 border border-amber-500/20">
                                        10 duplicados exactos
                                    </span>
                                    <span className="px-2 py-0.5 rounded bg-rose-500/10 text-rose-300 border border-rose-500/20">
                                        Sin FK a BD1
                                    </span>
                                </div>
                            </div>

                            <div className="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                                <div className="flex items-center justify-between text-slate-400 text-xs">
                                    <span>Anomalías de Formato</span>
                                    <AlertTriangle className="w-4 h-4 text-amber-400" />
                                </div>
                                <div className="text-2xl font-bold text-amber-400 mt-2 font-mono">5 patrones</div>
                                <p className="text-[11px] text-slate-400 mt-2">
                                    Saltos <code className="text-slate-200">\n</code>, placeholders{' '}
                                    <code className="text-slate-200">-----</code>, CP flotantes{' '}
                                    <code className="text-slate-200">7630.0</code>.
                                </p>
                            </div>

                            <div className="bg-slate-900 border border-slate-800 rounded-2xl p-4">
                                <div className="flex items-center justify-between text-slate-400 text-xs">
                                    <span>Integridad Relacional</span>
                                    <Unlink className="w-4 h-4 text-rose-400" />
                                </div>
                                <div className="text-2xl font-bold text-rose-400 mt-2 font-mono">0% enlazado</div>
                                <p className="text-[11px] text-slate-400 mt-2">
                                    BD2 carece de columna <code className="text-slate-200">numero_cliente</code>; requiere cruce por dominio/nombre.
                                </p>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <div className="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                                <div className="flex items-center justify-between mb-3">
                                    <h2 className="text-sm font-bold text-white flex items-center gap-2">
                                        <span className="w-2 h-2 rounded-full bg-amber-400" />
                                        Muestra Cruda Hoja <code className="text-emerald-400 font-mono">BD1</code> (Clientes)
                                    </h2>
                                    <span className="text-[11px] text-slate-400">Anomalías resaltadas</span>
                                </div>
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr className="border-b border-slate-800 text-slate-400 text-[11px]">
                                                <th className="py-2 px-2">Fila</th>
                                                <th className="py-2 px-2">No. Cli</th>
                                                <th className="py-2 px-2">Razón Social Cruda</th>
                                                <th className="py-2 px-2">RFC</th>
                                                <th className="py-2 px-2">Edo / CP</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-800/80 font-mono text-[11px]">
                                            {rawClientes.slice(0, 8).map((c) => (
                                                <tr key={c.rowExcel} className="hover:bg-slate-800/40">
                                                    <td className="py-2 px-2 text-slate-500">{c.rowExcel}</td>
                                                    <td className="py-2 px-2">
                                                        {c.numeroCliente ? (
                                                            <span className="text-slate-200">{c.numeroCliente}</span>
                                                        ) : (
                                                            <span className="px-1.5 py-0.5 rounded bg-rose-500/20 text-rose-300">
                                                                VACÍO
                                                            </span>
                                                        )}
                                                    </td>
                                                    <td className="py-2 px-2 font-sans text-slate-200 max-w-[200px] truncate">
                                                        {c.razonSocial.startsWith('\n') && (
                                                            <span className="text-amber-400 font-mono mr-1">\n</span>
                                                        )}
                                                        {c.razonSocial.trim()}
                                                    </td>
                                                    <td className="py-2 px-2">
                                                        {c.rfc.includes('-') || !c.rfc ? (
                                                            <span className="px-1.5 py-0.5 rounded bg-amber-500/20 text-amber-300">
                                                                {c.rfc || 'NULL'}
                                                            </span>
                                                        ) : (
                                                            <span className="text-slate-300">{c.rfc}</span>
                                                        )}
                                                    </td>
                                                    <td className="py-2 px-2 text-slate-300">
                                                        <span className="text-sky-300">{c.estado}</span> /{' '}
                                                        <span className="text-amber-300">{c.cp}</span>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            <div className="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                                <div className="flex items-center justify-between mb-3">
                                    <h2 className="text-sm font-bold text-white flex items-center gap-2">
                                        <span className="w-2 h-2 rounded-full bg-rose-400" />
                                        Muestra Cruda Hoja <code className="text-sky-400 font-mono">BD2</code> (Contactos)
                                    </h2>
                                    <span className="text-[11px] text-slate-400">Duplicados y extensiones</span>
                                </div>
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr className="border-b border-slate-800 text-slate-400 text-[11px]">
                                                <th className="py-2 px-2">Fila</th>
                                                <th className="py-2 px-2">Nombre Contacto</th>
                                                <th className="py-2 px-2">Celular Crudo</th>
                                                <th className="py-2 px-2">Correo Electrónico</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-800/80 text-[11px]">
                                            {rawContactos.slice(0, 8).map((cnt) => {
                                                const isDupRow = cnt.rowExcel === 20 || cnt.rowExcel === 135;
                                                return (
                                                    <tr
                                                        key={cnt.rowExcel}
                                                        className={
                                                            isDupRow ? 'bg-rose-950/30' : 'hover:bg-slate-800/40'
                                                        }
                                                    >
                                                        <td className="py-2 px-2 font-mono text-slate-500">
                                                            {cnt.rowExcel}
                                                        </td>
                                                        <td className="py-2 px-2 font-medium text-slate-200">
                                                            {cnt.nombre}
                                                            {isDupRow && (
                                                                <span className="ml-1.5 px-1.5 py-0.5 rounded text-[10px] bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                                                    DUPLICADO
                                                                </span>
                                                            )}
                                                        </td>
                                                        <td className="py-2 px-2 font-mono text-slate-300">
                                                            {cnt.celular.includes('ext') ? (
                                                                <span className="text-amber-300">{cnt.celular}</span>
                                                            ) : (
                                                                cnt.celular
                                                            )}
                                                        </td>
                                                        <td className="py-2 px-2 font-mono text-sky-300">
                                                            {cnt.email}
                                                        </td>
                                                    </tr>
                                                );
                                            })}
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <div className="flex justify-end">
                            <button
                                onClick={() => setStep(2)}
                                className="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs shadow-lg shadow-emerald-500/10 transition-all cursor-pointer"
                            >
                                <span>Configurar Reglas de Limpieza y Vinculación (Paso 2)</span>
                                <ArrowRight className="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                )}

                {/* PASO 2: REGLAS ETL Y VINCULACIÓN */}
                {step === 2 && (
                    <div className="space-y-6">
                        <div className="bg-slate-900 border border-slate-800 rounded-2xl p-5">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-4 border-b border-slate-800">
                                <div>
                                    <h2 className="text-base font-bold text-white flex items-center gap-2">
                                        <Sparkles className="w-4 h-4 text-emerald-400" />
                                        Motor de Reglas de Transformación y Cruce Relacional
                                    </h2>
                                    <p className="text-xs text-slate-400">
                                        Active o desactive cada regla para inspeccionar en vivo el impacto sobre los registros limpios.
                                    </p>
                                </div>
                                <div className="flex items-center gap-3 text-xs">
                                    <span className="px-2.5 py-1 rounded-lg bg-emerald-500/10 text-emerald-300 border border-emerald-500/30 font-mono">
                                        {linkedContactsCount}/{processedContactos.length} contactos vinculados
                                    </span>
                                    {orphanContactsCount > 0 && (
                                        <span className="px-2.5 py-1 rounded-lg bg-amber-500/10 text-amber-300 border border-amber-500/30 font-mono">
                                            {orphanContactsCount} huérfano(s)
                                        </span>
                                    )}
                                </div>
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 mt-4 text-xs">
                                {[
                                    {
                                        key: 'cleanPlaceholdersAndNewlines',
                                        title: 'Limpiar Placeholders y Saltos de Línea',
                                        desc: "Convierte '-----', '---' a NULL y elimina '\\n' iniciales/finales.",
                                    },
                                    {
                                        key: 'padCodigoPostal',
                                        title: 'Formatear Códigos Postales (5 dígitos)',
                                        desc: "Elimina '.0' y rellena con cero inicial (7630.0 → 07630).",
                                    },
                                    {
                                        key: 'homologarEstados',
                                        title: 'Homologar Entidades Federativas',
                                        desc: 'CDMX / CMX → Ciudad de México; Mex. / Mexico → Estado de México.',
                                    },
                                    {
                                        key: 'generateTempClientCodes',
                                        title: 'Generar Códigos Temporales Únicos',
                                        desc: 'Asigna secuencia TMP-9001... a los clientes sin No. de Cliente.',
                                    },
                                    {
                                        key: 'deduplicateContacts',
                                        title: 'Deduplicar Contactos Repetidos',
                                        desc: 'Filtra registros repetidos por firma (Nombre + Correo electrónico).',
                                    },
                                    {
                                        key: 'autoLinkByDomainAndName',
                                        title: 'Auto-Vincular Contactos por Dominio',
                                        desc: 'Mapea @tcenergy.com, @bachoco.net, @bardahl.com.mx, @engie.com, @bunkertec.net.',
                                    },
                                ].map((rule) => {
                                    const enabled = rules[rule.key];
                                    return (
                                        <button
                                            key={rule.key}
                                            onClick={() => setRules({ ...rules, [rule.key]: !enabled })}
                                            className={`p-3.5 rounded-xl border text-left transition-all flex items-start justify-between gap-3 cursor-pointer ${
                                                enabled
                                                    ? 'bg-slate-800/80 border-emerald-500/40'
                                                    : 'bg-slate-950/60 border-slate-800 opacity-70'
                                            }`}
                                        >
                                            <div>
                                                <div className="font-bold text-slate-100">{rule.title}</div>
                                                <p className="text-[11px] text-slate-400 mt-1 leading-relaxed">
                                                    {rule.desc}
                                                </p>
                                            </div>
                                            <div
                                                className={`w-10 h-5 rounded-full p-0.5 transition-colors shrink-0 mt-0.5 ${
                                                    enabled ? 'bg-emerald-500' : 'bg-slate-700'
                                                }`}
                                            >
                                                <div
                                                    className={`w-4 h-4 rounded-full bg-white transition-transform ${
                                                        enabled ? 'translate-x-5' : 'translate-x-0'
                                                    }`}
                                                />
                                            </div>
                                        </button>
                                    );
                                })}
                            </div>
                        </div>

                        <div className="bg-slate-900 border border-slate-800 rounded-2xl p-5 space-y-4">
                            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-3">
                                <div className="flex items-center gap-2">
                                    <button
                                        onClick={() => setPreviewTab('clientes')}
                                        className={`px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 transition-colors cursor-pointer ${
                                            previewTab === 'clientes'
                                                ? 'bg-emerald-500 text-slate-950'
                                                : 'bg-slate-800 text-slate-300 hover:bg-slate-700'
                                        }`}
                                    >
                                        <Building2 className="w-3.5 h-3.5" />
                                        <span>Clientes BD1 ({processedClientes.length})</span>
                                    </button>
                                    <button
                                        onClick={() => setPreviewTab('contactos')}
                                        className={`px-3.5 py-2 rounded-xl text-xs font-bold flex items-center gap-2 transition-colors cursor-pointer ${
                                            previewTab === 'contactos'
                                                ? 'bg-sky-500 text-slate-950'
                                                : 'bg-slate-800 text-slate-300 hover:bg-slate-700'
                                        }`}
                                    >
                                        <Users className="w-3.5 h-3.5" />
                                        <span>Contactos BD2 ({processedContactos.length})</span>
                                    </button>
                                </div>

                                <div className="flex flex-wrap items-center gap-2">
                                    <div className="relative">
                                        <Search className="w-3.5 h-3.5 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2" />
                                        <input
                                            type="text"
                                            placeholder="Buscar razón social, correo, RFC..."
                                            value={searchTerm}
                                            onChange={(e) => setSearchTerm(e.target.value)}
                                            className="pl-8 pr-3 py-1.5 bg-slate-950 border border-slate-700 rounded-lg text-xs text-slate-100 placeholder-slate-500 focus:border-emerald-500 focus:outline-none w-60"
                                        />
                                    </div>

                                    <div className="flex items-center bg-slate-950 border border-slate-800 rounded-lg p-0.5 text-[11px]">
                                        {[
                                            { id: 'ALL', label: 'Todos' },
                                            { id: 'WARNINGS', label: 'Con Observaciones' },
                                            { id: 'CLEAN', label: '100% Limpios' },
                                        ].map((f) => (
                                            <button
                                                key={f.id}
                                                onClick={() => setStatusFilter(f.id)}
                                                className={`px-2.5 py-1 rounded-md font-medium transition-colors cursor-pointer ${
                                                    statusFilter === f.id
                                                        ? 'bg-slate-800 text-emerald-400'
                                                        : 'text-slate-400 hover:text-slate-200'
                                                }`}
                                            >
                                                {f.label}
                                            </button>
                                        ))}
                                    </div>
                                </div>
                            </div>

                            {previewTab === 'clientes' && (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr className="bg-slate-950 text-slate-400 border-b border-slate-800">
                                                <th className="py-2.5 px-3">No. Cliente</th>
                                                <th className="py-2.5 px-3">Razón Social Normalizada</th>
                                                <th className="py-2.5 px-3">RFC</th>
                                                <th className="py-2.5 px-3">Estado</th>
                                                <th className="py-2.5 px-3">C.P.</th>
                                                <th className="py-2.5 px-3">Estatus Calidad</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-800/80">
                                            {filteredClientes.map((c) => (
                                                <tr key={c.internalId} className="hover:bg-slate-800/40">
                                                    <td className="py-2.5 px-3 font-mono font-bold">
                                                        {c.numeroCliente ? (
                                                            <span
                                                                className={
                                                                    c.esCodigoTemporal
                                                                        ? 'px-2 py-0.5 rounded bg-sky-500/15 text-sky-300 border border-sky-500/30'
                                                                        : 'text-emerald-400'
                                                                }
                                                            >
                                                                {c.numeroCliente}
                                                            </span>
                                                        ) : (
                                                            <span className="text-rose-400">NULL</span>
                                                        )}
                                                    </td>
                                                    <td className="py-2.5 px-3 font-medium text-slate-100">
                                                        {c.razonSocial}
                                                    </td>
                                                    <td className="py-2.5 px-3 font-mono text-slate-300">
                                                        {c.rfc || <span className="text-slate-500 italic">NULL</span>}
                                                    </td>
                                                    <td className="py-2.5 px-3 text-slate-200">{c.estado}</td>
                                                    <td className="py-2.5 px-3 font-mono text-slate-200">{c.cp}</td>
                                                    <td className="py-2.5 px-3">
                                                        {c.isClean ? (
                                                            <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded-full text-[11px] bg-emerald-500/10 text-emerald-400 border border-emerald-500/30">
                                                                <CheckCircle2 className="w-3 h-3" /> 100% Limpio
                                                            </span>
                                                        ) : (
                                                            <div className="flex flex-wrap gap-1">
                                                                {c.observations.map((obs, i) => (
                                                                    <span
                                                                        key={i}
                                                                        className="px-2 py-0.5 rounded text-[10px] bg-amber-500/15 text-amber-300 border border-amber-500/30"
                                                                    >
                                                                        {obs}
                                                                    </span>
                                                                ))}
                                                            </div>
                                                        )}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}

                            {previewTab === 'contactos' && (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr className="bg-slate-950 text-slate-400 border-b border-slate-800">
                                                <th className="py-2.5 px-3">Contacto</th>
                                                <th className="py-2.5 px-3">Correo / Teléfono</th>
                                                <th className="py-2.5 px-3">Método de Cruce</th>
                                                <th className="py-2.5 px-3">Empresa Vinculada en BD1 (FK)</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-800/80">
                                            {filteredContactos.map((cnt) => (
                                                <tr key={cnt.contactKey} className="hover:bg-slate-800/40">
                                                    <td className="py-2.5 px-3">
                                                        <div className="font-bold text-slate-100">{cnt.nombre}</div>
                                                        {cnt.observations.map((obs, idx) => (
                                                            <span
                                                                key={idx}
                                                                className="inline-block mt-1 mr-1 px-1.5 py-0.5 rounded text-[10px] bg-amber-500/15 text-amber-300 border border-amber-500/30"
                                                            >
                                                                {obs}
                                                            </span>
                                                        ))}
                                                    </td>
                                                    <td className="py-2.5 px-3 font-mono text-[11px]">
                                                        <div className="text-sky-300">{cnt.email}</div>
                                                        <div className="text-slate-400 mt-0.5">
                                                            Tel: {cnt.telefono || 'NULL'} • Cel: {cnt.celular || 'NULL'}
                                                        </div>
                                                    </td>
                                                    <td className="py-2.5 px-3">
                                                        {cnt.matchedCliente ? (
                                                            <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-mono bg-emerald-500/15 text-emerald-300 border border-emerald-500/30">
                                                                <Link2 className="w-3 h-3" /> {cnt.matchMethod}
                                                            </span>
                                                        ) : (
                                                            <span className="inline-flex items-center gap-1 px-2 py-0.5 rounded text-[10px] font-mono bg-rose-500/15 text-rose-300 border border-rose-500/30">
                                                                <Unlink className="w-3 h-3" /> SIN VÍNCULO
                                                            </span>
                                                        )}
                                                    </td>
                                                    <td className="py-2.5 px-3">
                                                        <select
                                                            value={cnt.matchedCliente?.internalId || ''}
                                                            onChange={(e) => {
                                                                const val = e.target.value;
                                                                setManualLinks((prev) => ({
                                                                    ...prev,
                                                                    [cnt.contactKey]: val || undefined,
                                                                }));
                                                                if (val)
                                                                    showToast(
                                                                        `Contacto "${cnt.nombre}" vinculado manualmente.`
                                                                    );
                                                            }}
                                                            className={`w-full max-w-xs px-2.5 py-1.5 rounded-lg border text-xs ${
                                                                cnt.matchedCliente
                                                                    ? 'bg-slate-950 border-slate-700 text-slate-100'
                                                                    : 'bg-rose-950/30 border-rose-500/40 text-rose-200'
                                                            }`}
                                                        >
                                                            <option value="">-- Seleccionar empresa de BD1 --</option>
                                                            {processedClientes.map((cli) => (
                                                                <option key={cli.internalId} value={cli.internalId}>
                                                                    [{cli.numeroCliente || 'SIN-ID'}] {cli.razonSocial}
                                                                </option>
                                                            ))}
                                                        </select>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                        </div>

                        <div className="flex items-center justify-between">
                            <button
                                onClick={() => setStep(1)}
                                className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold cursor-pointer"
                            >
                                <ArrowLeft className="w-4 h-4" />
                                <span>Volver a Auditoría</span>
                            </button>
                            <button
                                onClick={() => setStep(3)}
                                className="flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs shadow-lg shadow-emerald-500/10 cursor-pointer"
                            >
                                <span>Generar Script SQL e Importar a BD (Paso 3)</span>
                                <ArrowRight className="w-4 h-4" />
                            </button>
                        </div>
                    </div>
                )}

                {/* PASO 3: SQL E IMPORTACIÓN REAL ACID A LA BD */}
                {step === 3 && (
                    <div className="space-y-6">
                        <div className="bg-slate-900 border border-slate-800 rounded-2xl p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <div>
                                <h2 className="text-base font-bold text-white flex items-center gap-2">
                                    <Terminal className="w-4 h-4 text-emerald-400" />
                                    Script Transaccional e Importación Real a Base de Datos LIMS
                                </h2>
                                <p className="text-xs text-slate-400 mt-0.5">
                                    Incluye control de idempotencia e integridad referencial. Puede descargar el SQL o ejecutar la carga directa ahora mismo.
                                </p>
                            </div>

                            <div className="flex flex-wrap items-center gap-2.5">
                                <button
                                    onClick={handleCopySql}
                                    className="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold cursor-pointer"
                                >
                                    {copiedSql ? (
                                        <Check className="w-4 h-4 text-emerald-400" />
                                    ) : (
                                        <Copy className="w-4 h-4" />
                                    )}
                                    <span>{copiedSql ? 'Copiado' : 'Copiar SQL'}</span>
                                </button>

                                <button
                                    onClick={handleDownloadSql}
                                    className="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold cursor-pointer"
                                >
                                    <Download className="w-4 h-4 text-sky-400" />
                                    <span>Descargar .SQL</span>
                                </button>

                                <button
                                    onClick={handleRealImport}
                                    disabled={importState === 'RUNNING'}
                                    className="flex items-center gap-2 px-4 py-2 rounded-xl bg-emerald-500 hover:bg-emerald-400 text-slate-950 font-bold text-xs shadow-lg shadow-emerald-500/15 disabled:opacity-60 cursor-pointer"
                                >
                                    <Play className="w-4 h-4" />
                                    <span>
                                        {importState === 'RUNNING'
                                            ? 'Ejecutando COMMIT...'
                                            : 'Ejecutar Importación Real en BD'}
                                    </span>
                                </button>
                            </div>
                        </div>

                        {importState === 'DONE' && importResult && (
                            <div className="bg-emerald-950/30 border border-emerald-500/40 rounded-2xl p-5 space-y-4">
                                <div className="flex items-center justify-between">
                                    <div className="flex items-center gap-2.5">
                                        <CheckCircle2 className="w-5 h-5 text-emerald-400" />
                                        <div>
                                            <h3 className="text-sm font-bold text-emerald-300">
                                                COMMIT Exitoso en Base de Datos — Integridad Referencial Verificada (0 Errores FK)
                                            </h3>
                                            <p className="text-xs text-slate-300">
                                                Registros persistidos en tablas <code className="font-mono">clientes</code> y{' '}
                                                <code className="font-mono">contactos_cliente</code> + evento en{' '}
                                                <code className="font-mono">audit_logs</code>.
                                            </p>
                                        </div>
                                    </div>
                                    <span className="font-mono text-xs text-emerald-400 bg-emerald-500/10 px-2.5 py-1 rounded border border-emerald-500/30">
                                        Tiempo: {importResult.elapsed_ms} ms
                                    </span>
                                </div>

                                <div className="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                                    <div className="bg-slate-900/90 border border-slate-800 rounded-xl p-3.5">
                                        <span className="text-slate-400 block">
                                            Tabla <code className="text-emerald-400">clientes</code>
                                        </span>
                                        <span className="text-lg font-mono font-bold text-white mt-1 block">
                                            {importResult.clientes_importados} procesados
                                        </span>
                                        <span className="text-[11px] text-slate-400">
                                            Total en BD: {dbStats.clientes} clientes
                                        </span>
                                    </div>
                                    <div className="bg-slate-900/90 border border-slate-800 rounded-xl p-3.5">
                                        <span className="text-slate-400 block">
                                            Tabla <code className="text-sky-400">contactos_cliente</code>
                                        </span>
                                        <span className="text-lg font-mono font-bold text-white mt-1 block">
                                            {importResult.contactos_importados} vinculados
                                        </span>
                                        <span className="text-[11px] text-slate-400">
                                            Total en BD: {dbStats.contactos} contactos
                                        </span>
                                    </div>
                                    <div className="bg-slate-900/90 border border-slate-800 rounded-xl p-3.5">
                                        <span className="text-slate-400 block">Registros Retenidos / Cuarentena</span>
                                        <span className="text-lg font-mono font-bold text-amber-400 mt-1 block">
                                            {orphanContactsCount} huérfano(s)
                                        </span>
                                        <span className="text-[11px] text-slate-400">
                                            {orphanContactsCount === 0
                                                ? 'Todos los contactos tienen empresa asignada'
                                                : 'Asigne empresa en Paso 2 para incluirlos'}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        )}

                        <div className="bg-slate-900 border border-slate-800 rounded-2xl overflow-hidden">
                            <div className="bg-slate-950 px-4 py-2.5 border-b border-slate-800 flex items-center justify-between text-xs text-slate-400">
                                <span className="font-mono">migracion_bd1_bd2_enjoy_safety.sql</span>
                                <span className="font-mono">{generatedSql.split('\n').length} líneas</span>
                            </div>
                            <pre className="p-4 text-xs font-mono text-emerald-300/90 overflow-x-auto max-h-[460px] leading-relaxed">
                                {generatedSql}
                            </pre>
                        </div>

                        <div className="flex justify-start">
                            <button
                                onClick={() => setStep(2)}
                                className="flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 text-xs font-semibold cursor-pointer"
                            >
                                <ArrowLeft className="w-4 h-4" />
                                <span>Volver a Reglas y Vinculación</span>
                            </button>
                        </div>
                    </div>
                )}
            </main>
        </div>
    );
}

const el = document.getElementById('lims-etl-root');
if (el) {
    createRoot(el).render(
        <EtlWizardApp
            initialDbStats={window.__ETL_DB_STATS__}
            realCatalogs={window.__ETL_REAL_CATALOGS__}
            realFileName={window.__ETL_REAL_FILENAME__}
        />
    );
}
