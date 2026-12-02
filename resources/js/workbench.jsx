import React, { useState, useMemo, useRef } from 'react';
import { createRoot } from 'react-dom/client';
import {
    FileText,
    ClipboardCheck,
    Activity,
    DollarSign,
    Sliders,
    Award,
    CheckCircle2,
    ShieldCheck,
    Printer,
    Database,
    Building2,
    Calendar,
    Thermometer,
    Droplets,
    Gauge,
    FlaskConical,
    Lock,
    Unlock,
    Copy,
    Check,
    Camera,
    Package,
    Save,
    ExternalLink,
    LayoutDashboard,
    Plus,
    Trash2,
    AlertTriangle,
    BookOpen,
    Wrench,
    KeyRound,
    Wind,
    Clock,
    ChevronDown,
    ChevronUp,
} from 'lucide-react';

const CSRF_TOKEN = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';

// ============================================================================
// MOTOR MATEMÁTICO METROLÓGICO EN VIVO (JCGM 100:2008 / GUM + CONVERSIÓN %LEL)
// ============================================================================
function calcularCanalGUM(channel, mrc) {
    const factor = channel.tieneConversionLEL ? Number(channel.factorConversion) : 1.0;

    const diagSI = Number(channel.lecturaDiagnosticoCruda) * factor;
    const l1SI = Number(channel.l1Cruda) * factor;
    const l2SI = Number(channel.l2Cruda) * factor;
    const l3SI = Number(channel.l3Cruda) * factor;

    const errorInicial = diagSI - mrc.valorCertificado;

    const lp = (l1SI + l2SI + l3SI) / 3.0;
    const errorPromedio = lp - mrc.valorCertificado;

    const varianza =
        (Math.pow(l1SI - lp, 2) + Math.pow(l2SI - lp, 2) + Math.pow(l3SI - lp, 2)) / 2.0;
    const stdDev = Math.sqrt(varianza);

    const uMRC = mrc.incertidumbreU / (mrc.k || 2);
    const fStudent = channel.usarFactorStudent ? 1.32 : 1.0;
    const uRep = (fStudent * stdDev) / Math.sqrt(3);

    const resSI = Number(channel.resolucionEquipo) * factor;
    const uRes = resSI / Math.sqrt(12);

    const ucSquared = Math.pow(uMRC, 2) + Math.pow(uRep, 2) + Math.pow(uRes, 2);
    const uc = Math.sqrt(ucSquared);

    const contribMRC = ucSquared > 0 ? (Math.pow(uMRC, 2) / ucSquared) * 100 : 0;
    const contribRep = ucSquared > 0 ? (Math.pow(uRep, 2) / ucSquared) * 100 : 0;
    const contribRes = ucSquared > 0 ? (Math.pow(uRes, 2) / ucSquared) * 100 : 0;
    const sumaContrib = contribMRC + contribRep + contribRes;

    const k = 2;
    const U = k * uc;

    return {
        diagSI,
        l1SI,
        l2SI,
        l3SI,
        errorInicial,
        lp,
        errorPromedio,
        stdDev,
        uMRC,
        uRep,
        uRes,
        uc,
        contribMRC,
        contribRep,
        contribRes,
        sumaContrib,
        U,
        k,
    };
}

function WorkbenchApp({ initialData, initialTab }) {
    const [activeTab, setActiveTab] = useState(initialTab || 'datosC');
    const [guiaEquipo, setGuiaEquipo] = useState(initialData.guiaEquipo || null);
    const [showQuickGuide, setShowQuickGuide] = useState(false);
    const [catalogoMrc] = useState(initialData.catalogoMrc || []);
    const [ordenesDisponibles] = useState(initialData.ordenesDisponibles || []);
    const [stats] = useState(initialData.stats || { clientesCount: 0, contactosCount: 0, mrcVigentesCount: 0 });
    const [order, setOrder] = useState(initialData.order);
    const [channels, setChannels] = useState(initialData.channels || []);
    const [calibracionBloqueada, setCalibracionBloqueada] = useState(Boolean(initialData.calibracionBloqueada));
    const [qrSvg, setQrSvg] = useState(initialData.qrSvg || '');
    const [verifyUrl, setVerifyUrl] = useState(initialData.verifyUrl || '');
    const [certHash, setCertHash] = useState(initialData.certificadoHash || '');
    const [saving, setSaving] = useState(false);
    const [locking, setLocking] = useState(false);
    const [uploadingPhoto, setUploadingPhoto] = useState(false);
    const [uploadingDiagPhoto, setUploadingDiagPhoto] = useState(false);
    const [recepcionPhotoDesc, setRecepcionPhotoDesc] = useState('');
    const [diagPhotoDesc, setDiagPhotoDesc] = useState('');
    const [toastMsg, setToastMsg] = useState(null);
    const [toastType, setToastType] = useState('success');
    const [copiedSql, setCopiedSql] = useState(false);
    const photoInputRef = useRef(null);
    const diagPhotoInputRef = useRef(null);

    const showToast = (msg, type = 'success') => {
        setToastMsg(msg);
        setToastType(type);
        setTimeout(() => setToastMsg(null), 4000);
    };

    const resultadosCanales = useMemo(() => {
        return channels.map((ch) => {
            const mrc = catalogoMrc.find((m) => Number(m.id) === Number(ch.mrcId)) || catalogoMrc[0];
            const calc = calcularCanalGUM(ch, mrc);
            return { channel: ch, mrc, calc };
        });
    }, [channels, catalogoMrc]);

    const promediosAmbientales = useMemo(() => {
        const {
            tempInicial,
            tempFinal,
            humedadInicial,
            humedadFinal,
            presionInicial,
            presionFinal,
        } = order.condicionesAmbientales;
        return {
            tempProm: ((Number(tempInicial) + Number(tempFinal)) / 2).toFixed(1),
            humedadProm: ((Number(humedadInicial) + Number(humedadFinal)) / 2).toFixed(1),
            presionProm: ((Number(presionInicial) + Number(presionFinal)) / 2).toFixed(1),
        };
    }, [order.condicionesAmbientales]);

    const totalesCotizacion = useMemo(() => {
        const subtotal = (order.cotizacionFA71_2.partidas || []).reduce(
            (acc, item) => acc + Number(item.cantidad || 0) * Number(item.precioUnitario || 0),
            0
        );
        const iva = subtotal * 0.16;
        return { subtotal, iva, total: subtotal + iva };
    }, [order.cotizacionFA71_2.partidas]);

    const updateChannelField = (id, field, value) => {
        if (calibracionBloqueada) {
            showToast('La hoja está firmada y bloqueada. Desbloquee para editar lecturas.', 'warning');
            return;
        }
        setChannels((prev) => prev.map((ch) => (ch.id === id ? { ...ch, [field]: value } : ch)));
    };

    const updateAmbiental = (field, value) => {
        if (calibracionBloqueada) {
            showToast('La hoja está firmada y bloqueada.', 'warning');
            return;
        }
        setOrder((prev) => ({
            ...prev,
            condicionesAmbientales: {
                ...prev.condicionesAmbientales,
                [field]: value,
            },
        }));
    };

    const handleSaveToDatabase = async () => {
        setSaving(true);
        try {
            const res = await fetch(`/api/ordenes/${encodeURIComponent(order.folio)}/save`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: JSON.stringify({ order, channels }),
            });
            const json = await res.json();
            if (!res.ok) {
                showToast(json.message || 'Error al guardar en base de datos.', 'error');
                return;
            }
            if (json.data) {
                setOrder(json.data.order);
                setChannels(json.data.channels);
                setGuiaEquipo(json.data.guiaEquipo || null);
                setCalibracionBloqueada(Boolean(json.data.calibracionBloqueada));
                setQrSvg(json.data.qrSvg || qrSvg);
                setCertHash(json.data.certificadoHash || certHash);
            }
            showToast(json.message || 'Cambios guardados en base de datos.');
        } catch (err) {
            showToast('Error de conexión con el servidor Laravel.', 'error');
        } finally {
            setSaving(false);
        }
    };

    const handleToggleLockAndEmit = async () => {
        setLocking(true);
        try {
            if (!calibracionBloqueada) {
                await handleSaveToDatabase();
            }
            const res = await fetch(`/api/ordenes/${encodeURIComponent(order.folio)}/lock`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: JSON.stringify({ bloquear: !calibracionBloqueada }),
            });
            const json = await res.json();
            if (!res.ok) {
                showToast(json.message || 'No se pudo cambiar el estado de firma.', 'error');
                return;
            }
            if (json.data) {
                setOrder(json.data.order);
                setChannels(json.data.channels);
                setGuiaEquipo(json.data.guiaEquipo || null);
                setCalibracionBloqueada(Boolean(json.data.calibracionBloqueada));
                setQrSvg(json.data.qrSvg || qrSvg);
                setVerifyUrl(json.data.verifyUrl || verifyUrl);
                setCertHash(json.data.certificadoHash || '');
            }
            showToast(json.message);
        } catch (err) {
            showToast('Error al firmar y autorizar hoja.', 'error');
        } finally {
            setLocking(false);
        }
    };

    const handlePhotoUpload = async (e, etapa = 'RECEPCION') => {
        const file = e.target.files?.[0];
        if (!file) return;

        const isDiag = etapa === 'DIAGNOSTICO';
        if (isDiag) setUploadingDiagPhoto(true);
        else setUploadingPhoto(true);

        try {
            const fd = new FormData();
            fd.append('foto', file);
            fd.append('etapa', etapa);
            const customDesc = isDiag ? diagPhotoDesc.trim() : recepcionPhotoDesc.trim();
            fd.append(
                'descripcion',
                customDesc ||
                    (isDiag
                        ? `Diagnóstico ${order.equipo.marca} ${order.equipo.modelo}`
                        : `Recepción ${order.equipo.marca} ${order.equipo.modelo}`)
            );

            const res = await fetch(`/api/ordenes/${encodeURIComponent(order.folio)}/evidencia`, {
                method: 'POST',
                headers: {
                    Accept: 'application/json',
                    'X-CSRF-TOKEN': CSRF_TOKEN,
                },
                body: fd,
            });
            const json = await res.json();
            if (!res.ok) {
                showToast(json.message || 'No se pudo subir la fotografía.', 'error');
                return;
            }
            if (isDiag) {
                setOrder((prev) => ({
                    ...prev,
                    diagnosticoFM74_2: {
                        ...prev.diagnosticoFM74_2,
                        evidencias: [...(prev.diagnosticoFM74_2.evidencias || []), json.evidencia],
                    },
                }));
                setDiagPhotoDesc('');
            } else {
                setOrder((prev) => ({
                    ...prev,
                    checklistFM74_1: {
                        ...prev.checklistFM74_1,
                        evidencias: [...(prev.checklistFM74_1.evidencias || []), json.evidencia],
                    },
                }));
                setRecepcionPhotoDesc('');
            }
            showToast(json.message || 'Fotografía guardada en el expediente.');
        } catch (err) {
            showToast('Error al cargar fotografía.', 'error');
        } finally {
            if (isDiag) {
                setUploadingDiagPhoto(false);
                if (diagPhotoInputRef.current) diagPhotoInputRef.current.value = '';
            } else {
                setUploadingPhoto(false);
                if (photoInputRef.current) photoInputRef.current.value = '';
            }
        }
    };

    const handleDeletePhoto = async (evidenciaId, etapa = 'RECEPCION') => {
        try {
            const res = await fetch(
                `/api/ordenes/${encodeURIComponent(order.folio)}/evidencia/${evidenciaId}`,
                {
                    method: 'DELETE',
                    headers: {
                        Accept: 'application/json',
                        'X-CSRF-TOKEN': CSRF_TOKEN,
                    },
                }
            );
            const json = await res.json();
            if (!res.ok) {
                showToast(json.message || 'No se pudo eliminar la fotografía.', 'error');
                return;
            }
            if (etapa === 'DIAGNOSTICO') {
                setOrder((prev) => ({
                    ...prev,
                    diagnosticoFM74_2: {
                        ...prev.diagnosticoFM74_2,
                        evidencias: (prev.diagnosticoFM74_2.evidencias || []).filter(
                            (ev) => ev.id !== evidenciaId
                        ),
                    },
                }));
            } else {
                setOrder((prev) => ({
                    ...prev,
                    checklistFM74_1: {
                        ...prev.checklistFM74_1,
                        evidencias: (prev.checklistFM74_1.evidencias || []).filter(
                            (ev) => ev.id !== evidenciaId
                        ),
                    },
                }));
            }
            showToast(json.message || 'Fotografía eliminada.');
        } catch (err) {
            showToast('Error al eliminar fotografía.', 'error');
        }
    };

    const addPartida = () => {
        setOrder((prev) => ({
            ...prev,
            cotizacionFA71_2: {
                ...prev.cotizacionFA71_2,
                partidas: [
                    ...(prev.cotizacionFA71_2.partidas || []),
                    {
                        id: Date.now(),
                        concepto: 'Mantenimiento preventivo / reemplazo de sensor',
                        cantidad: 1,
                        precioUnitario: 1200.0,
                    },
                ],
            },
        }));
    };

    const updatePartida = (id, field, value) => {
        setOrder((prev) => ({
            ...prev,
            cotizacionFA71_2: {
                ...prev.cotizacionFA71_2,
                partidas: prev.cotizacionFA71_2.partidas.map((p) =>
                    p.id === id ? { ...p, [field]: value } : p
                ),
            },
        }));
    };

    const removePartida = (id) => {
        setOrder((prev) => ({
            ...prev,
            cotizacionFA71_2: {
                ...prev.cotizacionFA71_2,
                partidas: prev.cotizacionFA71_2.partidas.filter((p) => p.id !== id),
            },
        }));
    };

    const copyMigrationScript = () => {
        const scriptText = `# Script Python ETL para migrar BD1 (Clientes) y BD2 (Contactos) de Excel a PostgreSQL
import pandas as pd
import psycopg2

excel_path = "26-0477 - TCEM TECHNICAL - GMI - GS700 - 724295.xlsx"
df_clientes = pd.read_excel(excel_path, sheet_name="BD1").dropna(subset=["RAZON SOCIAL"])
df_contactos = pd.read_excel(excel_path, sheet_name="BD2").dropna(subset=["NOMBRE"])`;
        navigator.clipboard?.writeText(scriptText);
        setCopiedSql(true);
        showToast('Script Python de migración BD1/BD2 copiado al portapapeles.');
        setTimeout(() => setCopiedSql(false), 2500);
    };

    const tabs = [
        { id: 'app', code: 'FA71.1_0', label: '1. Solicitud y Capacidad', icon: FileText },
        { id: 'chk', code: 'FM74.1_0', label: '2. Checklist Entrada', icon: ClipboardCheck },
        { id: 'diag', code: 'FM74.2_0', label: '3. Diagnóstico y MRC', icon: FlaskConical },
        { id: 'cot', code: 'FA71.2_0', label: '4. Cotización', icon: DollarSign },
        { id: 'datosC', code: 'FM72.1_1', label: '5. Calibración GUM', icon: Sliders },
        { id: 'cert', code: 'FM78.1_0', label: '6. Certificado PDF', icon: Award },
        { id: 'guia', code: 'MANT.', label: 'Guía Equipo', icon: Wrench },
        { id: 'etl', code: 'BD1/BD2', label: 'Catálogos y ETL', icon: Database },
    ];

    return (
        <div className="min-h-screen bg-slate-100 text-slate-800 font-sans antialiased">
            <style>{`
                @media print {
                    body * { visibility: hidden; }
                    #printable-certificate, #printable-certificate * { visibility: visible; }
                    #printable-certificate {
                        position: absolute; left: 0; top: 0; width: 100%;
                        box-shadow: none !important; border: none !important;
                        margin: 0 !important; padding: 10mm !important;
                    }
                    .no-print { display: none !important; }
                }
            `}</style>

            {toastMsg && (
                <div
                    className={`no-print fixed bottom-5 right-5 z-50 flex items-center gap-2.5 px-4 py-3 rounded-xl shadow-xl border text-sm animate-fade-in ${
                        toastType === 'error'
                            ? 'bg-rose-950 text-rose-100 border-rose-700'
                            : toastType === 'warning'
                              ? 'bg-amber-950 text-amber-100 border-amber-700'
                              : 'bg-slate-900 text-white border-slate-700'
                    }`}
                >
                    {toastType === 'error' ? (
                        <AlertTriangle className="w-4 h-4 text-rose-400 shrink-0" />
                    ) : (
                        <CheckCircle2 className="w-4 h-4 text-emerald-400 shrink-0" />
                    )}
                    <span>{toastMsg}</span>
                </div>
            )}

            {/* BARRA SUPERIOR INSTITUCIONAL */}
            <header className="no-print bg-slate-900 text-white border-b border-slate-800 sticky top-0 z-30 shadow-md">
                <div className="max-w-7xl mx-auto px-4 sm:px-6 py-3 flex flex-col xl:flex-row xl:items-center xl:justify-between gap-3">
                    <div className="flex items-center gap-3">
                        <div className="w-10 h-10 rounded-xl bg-emerald-500/20 border border-emerald-400/40 flex items-center justify-center text-emerald-400 font-bold text-lg shadow-inner">
                            ES
                        </div>
                        <div>
                            <div className="flex items-center gap-2">
                                <h1 className="font-bold text-base sm:text-lg tracking-tight text-white">
                                    ENJOY SAFETY{' '}
                                    <span className="text-emerald-400 font-normal">| LIMS Metrología</span>
                                </h1>
                                <span className="hidden sm:inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-emerald-500/20 text-emerald-300 border border-emerald-500/30">
                                    ISO/IEC 17025 • EMA
                                </span>
                            </div>
                            <p className="text-xs text-slate-400">
                                Laboratorio de Calibración de Detectores de Gas • Flujo Integral Digitalizado
                            </p>
                        </div>
                    </div>

                    <div className="flex flex-wrap items-center gap-2 sm:gap-3">
                        {/* Resumen y Selector de Orden Activa */}
                        <div className="flex flex-wrap items-center gap-2 sm:gap-3 bg-slate-800/90 px-3 py-1.5 rounded-xl border border-slate-700/80 text-xs">
                            <div>
                                <span className="text-slate-400 block text-[10px] uppercase tracking-wider">
                                    Folio Informe
                                </span>
                                <select
                                    value={order.folio}
                                    onChange={(e) => {
                                        window.location.href = `/ordenes/${encodeURIComponent(e.target.value)}`;
                                    }}
                                    className="bg-transparent font-mono font-bold text-emerald-400 text-sm focus:outline-none cursor-pointer"
                                >
                                    {ordenesDisponibles.map((o) => (
                                        <option key={o.folio} value={o.folio} className="bg-slate-900 text-white">
                                            {o.folio} ({o.equipo})
                                        </option>
                                    ))}
                                </select>
                            </div>
                            <div className="h-6 w-px bg-slate-700 hidden sm:block" />
                            <div className="hidden sm:block max-w-[160px]">
                                <span className="text-slate-400 block text-[10px] uppercase tracking-wider">
                                    Cliente
                                </span>
                                <span className="font-semibold text-slate-100 truncate block">
                                    {order.cliente.razonSocial}
                                </span>
                            </div>
                            <div className="h-6 w-px bg-slate-700 hidden md:block" />
                            <div className="hidden md:block">
                                <span className="text-slate-400 block text-[10px] uppercase tracking-wider">
                                    Instrumento
                                </span>
                                <span className="font-medium text-slate-200">
                                    {order.equipo.marca} {order.equipo.modelo}{' '}
                                    <span className="text-slate-400">(S/N {order.equipo.serie})</span>
                                </span>
                            </div>
                            <div className="h-6 w-px bg-slate-700" />
                            <div>
                                <span className="text-slate-400 block text-[10px] uppercase tracking-wider">
                                    Estatus
                                </span>
                                <span
                                    className={`inline-flex items-center gap-1 font-semibold ${
                                        calibracionBloqueada ? 'text-emerald-400' : 'text-amber-400'
                                    }`}
                                >
                                    <span
                                        className={`w-2 h-2 rounded-full ${
                                            calibracionBloqueada
                                                ? 'bg-emerald-400'
                                                : 'bg-amber-400 animate-pulse'
                                        }`}
                                    />
                                    {calibracionBloqueada ? 'Autorizado / Emitido' : order.estatus}
                                </span>
                            </div>
                        </div>

                        {/* Acciones Globales: Guardar BD, ETL, Filament Admin */}
                        <button
                            onClick={handleSaveToDatabase}
                            disabled={saving}
                            className="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white text-xs font-bold shadow-sm transition-colors disabled:opacity-60 cursor-pointer"
                        >
                            <Save className="w-3.5 h-3.5" />
                            <span>{saving ? 'Guardando...' : 'Guardar en BD'}</span>
                        </button>

                        <a
                            href="/etl"
                            className="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-slate-200 border border-slate-700 text-xs font-semibold transition-colors"
                        >
                            <Database className="w-3.5 h-3.5 text-sky-400" />
                            <span>Asistente ETL</span>
                        </a>

                        <a
                            href="/admin"
                            className="flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-800 hover:bg-slate-700 text-emerald-300 border border-emerald-500/30 text-xs font-semibold transition-colors"
                        >
                            <LayoutDashboard className="w-3.5 h-3.5" />
                            <span>Admin Filament</span>
                        </a>
                    </div>
                </div>

                {/* NAVEGACIÓN DE PESTAÑAS DEL WORKFLOW (1_App -> 6_Cert + ETL) */}
                <div className="bg-slate-950/60 border-t border-slate-800/80 overflow-x-auto">
                    <nav className="max-w-7xl mx-auto px-4 sm:px-6 flex items-center gap-1 py-1.5">
                        {tabs.map((tab) => {
                            const Icon = tab.icon;
                            const isActive = activeTab === tab.id;
                            return (
                                <button
                                    key={tab.id}
                                    onClick={() => setActiveTab(tab.id)}
                                    className={`flex items-center gap-2 px-3 py-2 rounded-lg text-xs font-medium whitespace-nowrap transition-all cursor-pointer ${
                                        isActive
                                            ? 'bg-emerald-600 text-white shadow-sm'
                                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                    }`}
                                >
                                    <Icon className="w-3.5 h-3.5 shrink-0" />
                                    <span>{tab.label}</span>
                                    <span
                                        className={`text-[10px] font-mono px-1.5 py-0.5 rounded ${
                                            isActive
                                                ? 'bg-emerald-700/80 text-emerald-100'
                                                : 'bg-slate-800 text-slate-400'
                                        }`}
                                    >
                                        {tab.code}
                                    </span>
                                </button>
                            );
                        })}
                    </nav>
                </div>
            </header>

            <main className="max-w-7xl mx-auto px-4 sm:px-6 py-6">
                {/* BANNER RÁPIDO DESPLEGABLE DE GUÍA DE MANTENIMIENTO EN PESTAÑAS DE DIAGNÓSTICO Y CALIBRACIÓN */}
                {(activeTab === 'diag' || activeTab === 'datosC') && guiaEquipo && (
                    <div className="no-print mb-5 bg-slate-900 text-slate-100 rounded-2xl border border-slate-700 shadow-sm overflow-hidden">
                        <button
                            onClick={() => setShowQuickGuide(!showQuickGuide)}
                            className="w-full px-5 py-3 flex flex-wrap items-center justify-between gap-3 text-left hover:bg-slate-800/80 transition-colors cursor-pointer"
                        >
                            <div className="flex items-center gap-3">
                                <div className="w-8 h-8 rounded-lg bg-emerald-500/20 border border-emerald-500/30 flex items-center justify-center text-emerald-400">
                                    <Wrench className="w-4 h-4" />
                                </div>
                                <div>
                                    <div className="text-xs font-bold text-white flex items-center gap-2">
                                        <span>Guía Rápida de Modo Mantenimiento: {guiaEquipo.marca} {guiaEquipo.modelo}</span>
                                        {guiaEquipo.codigoAcceso && (
                                            <span className="font-mono text-[11px] px-2 py-0.5 rounded bg-amber-500/20 text-amber-300 border border-amber-500/30">
                                                {guiaEquipo.codigoAcceso}
                                            </span>
                                        )}
                                    </div>
                                    <p className="text-[11px] text-slate-400">
                                        Flujo: {guiaEquipo.flujoRecomendado || 'N/A'} • Estabilización: {guiaEquipo.tiempoEstabilizacionSeg || 60} s • Clic para {showQuickGuide ? 'ocultar' : 'ver pasos de ingreso'}
                                    </p>
                                </div>
                            </div>
                            <div className="flex items-center gap-2 text-xs text-emerald-400 font-semibold">
                                <span>{showQuickGuide ? 'Ocultar pasos' : 'Ver pasos'}</span>
                                {showQuickGuide ? <ChevronUp className="w-4 h-4" /> : <ChevronDown className="w-4 h-4" />}
                            </div>
                        </button>

                        {showQuickGuide && (
                            <div className="px-5 pb-4 pt-2 border-t border-slate-800 grid grid-cols-1 lg:grid-cols-2 gap-4 text-xs">
                                <div>
                                    <h4 className="font-bold text-emerald-400 uppercase text-[11px] tracking-wider mb-2">
                                        Ingreso a Modo Mantenimiento / Servicio
                                    </h4>
                                    <ol className="space-y-1.5 list-decimal list-inside text-slate-200">
                                        {(guiaEquipo.pasosModoMantenimiento || []).map((p, idx) => (
                                            <li key={idx} className="leading-relaxed">{p}</li>
                                        ))}
                                    </ol>
                                </div>
                                <div>
                                    <h4 className="font-bold text-sky-400 uppercase text-[11px] tracking-wider mb-2">
                                        Procedimiento Cero / Span
                                    </h4>
                                    <ol className="space-y-1.5 list-decimal list-inside text-slate-200">
                                        {(guiaEquipo.pasosCalibracion || []).map((p, idx) => (
                                            <li key={idx} className="leading-relaxed">{p}</li>
                                        ))}
                                    </ol>
                                </div>
                                {(guiaEquipo.advertencias || order.equipo.instruccionesMantenimiento) && (
                                    <div className="lg:col-span-2 flex flex-col sm:flex-row gap-3 pt-2 border-t border-slate-800">
                                        {guiaEquipo.advertencias && (
                                            <div className="flex-1 bg-amber-500/10 border border-amber-500/30 rounded-xl p-3 text-amber-200">
                                                <strong className="block text-amber-300 mb-0.5">⚠ Advertencia Técnica:</strong>
                                                {guiaEquipo.advertencias}
                                            </div>
                                        )}
                                        {order.equipo.instruccionesMantenimiento && (
                                            <div className="flex-1 bg-sky-500/10 border border-sky-500/30 rounded-xl p-3 text-sky-200">
                                                <strong className="block text-sky-300 mb-0.5">Nota Específica (S/N {order.equipo.serie}):</strong>
                                                {order.equipo.instruccionesMantenimiento}
                                            </div>
                                        )}
                                    </div>
                                )}
                            </div>
                        )}
                    </div>
                )}

                {/* PESTAÑA 1: SOLICITUD Y REVISIÓN DE CAPACIDAD (FA71.1_0) */}
                {activeTab === 'app' && (
                    <div className="space-y-6">
                        <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                                <div>
                                    <span className="text-xs font-mono font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                                        FORMATO CONTROLADO FA71.1_0
                                    </span>
                                    <h2 className="text-xl font-bold text-slate-900 mt-2">
                                        Solicitud de Servicio y Revisión de Capacidad del Laboratorio
                                    </h2>
                                    <p className="text-sm text-slate-500">
                                        Catálogos relacionales integrados (BD1 Clientes + BD2 Contactos) con liberación de folio por Gerencia Técnica.
                                    </p>
                                </div>
                                <div className="bg-slate-50 border border-slate-200 rounded-xl px-4 py-2.5 text-right">
                                    <div className="text-xs text-slate-500">No. de Certificado Asignado</div>
                                    <div className="text-lg font-mono font-bold text-slate-900">{order.folio}</div>
                                </div>
                            </div>

                            <div className="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
                                <div className="bg-slate-50/70 rounded-xl p-4 border border-slate-200/80 space-y-3">
                                    <div className="flex items-center gap-2 text-slate-800 font-semibold text-sm">
                                        <Building2 className="w-4 h-4 text-emerald-600" />
                                        <span>Datos del Cliente (Catálogo BD1 / BD2)</span>
                                    </div>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                        <div className="sm:col-span-2">
                                            <label className="block text-slate-500 mb-1">Razón Social</label>
                                            <input
                                                type="text"
                                                value={order.cliente.razonSocial}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        cliente: { ...order.cliente, razonSocial: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg font-medium text-slate-800"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">RFC</label>
                                            <input
                                                type="text"
                                                value={order.cliente.rfc}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        cliente: { ...order.cliente, rfc: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg font-mono"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">No. Cliente</label>
                                            <input
                                                type="text"
                                                value={order.cliente.numeroCliente}
                                                readOnly
                                                className="w-full px-3 py-2 bg-slate-100 border border-slate-200 rounded-lg font-mono text-slate-600"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">Contacto Solicitante</label>
                                            <input
                                                type="text"
                                                value={order.contacto.nombre}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        contacto: { ...order.contacto, nombre: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">Correo Electrónico</label>
                                            <input
                                                type="email"
                                                value={order.contacto.email}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        contacto: { ...order.contacto, email: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div className="bg-slate-50/70 rounded-xl p-4 border border-slate-200/80 space-y-3">
                                    <div className="flex items-center gap-2 text-slate-800 font-semibold text-sm">
                                        <Activity className="w-4 h-4 text-emerald-600" />
                                        <span>Identificación del Ítem a Calibrar</span>
                                    </div>
                                    <div className="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs">
                                        <div>
                                            <label className="block text-slate-500 mb-1">Descripción</label>
                                            <input
                                                type="text"
                                                value={order.equipo.descripcion}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        equipo: { ...order.equipo, descripcion: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">Tipo de Equipo</label>
                                            <select
                                                value={order.equipo.tipo}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        equipo: { ...order.equipo, tipo: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg"
                                            >
                                                <option value="Portátil">Portátil</option>
                                                <option value="Fijo">Fijo</option>
                                            </select>
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">Marca</label>
                                            <input
                                                type="text"
                                                value={order.equipo.marca}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        equipo: { ...order.equipo, marca: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg font-semibold"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">Modelo</label>
                                            <input
                                                type="text"
                                                value={order.equipo.modelo}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        equipo: { ...order.equipo, modelo: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg font-semibold"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">Número de Serie</label>
                                            <input
                                                type="text"
                                                value={order.equipo.serie}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        equipo: { ...order.equipo, serie: e.target.value },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg font-mono font-bold text-slate-900"
                                            />
                                        </div>
                                        <div>
                                            <label className="block text-slate-500 mb-1">Condición de Pago</label>
                                            <select
                                                value={order.solicitudFA71_1.condicionPago}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        solicitudFA71_1: {
                                                            ...order.solicitudFA71_1,
                                                            condicionPago: e.target.value,
                                                        },
                                                    })
                                                }
                                                className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg"
                                            >
                                                <option value="Contado">Contado</option>
                                                <option value="Crédito">Crédito</option>
                                                <option value="Anticipo">Anticipo</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div className="mt-6 bg-slate-50 rounded-xl p-5 border border-slate-200">
                                <h3 className="text-sm font-bold text-slate-800 mb-3 flex items-center gap-2">
                                    <ShieldCheck className="w-4 h-4 text-emerald-600" />
                                    Revisión de Capacidad y Recursos del Laboratorio (ISO/IEC 17025 §7.1)
                                </h3>
                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 text-xs">
                                    {[
                                        { key: 'capMetodo', label: '¿Se cuenta con método de calibración?' },
                                        { key: 'capEquipo', label: '¿Se dispone de equipo patrón (MRC) vigente?' },
                                        { key: 'capPersonal', label: '¿Se dispone de personal técnico competente?' },
                                        { key: 'capTiempo', label: '¿Se cumple con el tiempo de entrega solicitado?' },
                                        { key: 'metodoApropiado', label: '¿El método es apropiado para el cliente?' },
                                    ].map((item) => (
                                        <label
                                            key={item.key}
                                            className="flex items-center justify-between bg-white p-3 rounded-lg border border-slate-200 cursor-pointer hover:border-emerald-400"
                                        >
                                            <span className="text-slate-700 font-medium pr-2">{item.label}</span>
                                            <input
                                                type="checkbox"
                                                checked={Boolean(order.solicitudFA71_1[item.key])}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        solicitudFA71_1: {
                                                            ...order.solicitudFA71_1,
                                                            [item.key]: e.target.checked,
                                                        },
                                                    })
                                                }
                                                className="w-4 h-4 accent-emerald-600 rounded"
                                            />
                                        </label>
                                    ))}
                                    <div className="flex items-center justify-between bg-emerald-50 p-3 rounded-lg border border-emerald-200">
                                        <span className="text-emerald-900 font-bold">Dictamen Gerencia Técnica:</span>
                                        <span className="px-2.5 py-1 rounded-md bg-emerald-600 text-white font-bold">
                                            {order.solicitudFA71_1.servicioAprobado ? 'ES CAPAZ / APROBADO' : 'PENDIENTE'}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                )}

                {/* PESTAÑA 2: CHECKLIST DE ENTRADA (FM74.1_0) */}
                {activeTab === 'chk' && (
                    <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-6">
                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                            <div>
                                <span className="text-xs font-mono font-semibold text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-200">
                                    FORMATO CONTROLADO FM74.1_0
                                </span>
                                <h2 className="text-xl font-bold text-slate-900 mt-2">
                                    Checklist de Recepción, Integridad Física y Control de Resguardo
                                </h2>
                                <p className="text-sm text-slate-500">
                                    Registro logístico al ingreso, verificación de accesorios, reporte fotográfico y alerta de resguardo a 2 años.
                                </p>
                            </div>
                            <div className="flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-800 px-3.5 py-2 rounded-xl text-xs">
                                <Calendar className="w-4 h-4 text-amber-600 shrink-0" />
                                <div>
                                    <span className="block font-semibold">Límite de Resguardo (2 años):</span>
                                    <span className="font-mono">{order.checklistFM74_1.fechaLimiteResguardo}</span>
                                </div>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                            <div className="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-2">
                                <span className="text-slate-500 block">Método de Recepción</span>
                                <select
                                    value={order.checklistFM74_1.metodoRecepcion}
                                    onChange={(e) =>
                                        setOrder({
                                            ...order,
                                            checklistFM74_1: {
                                                ...order.checklistFM74_1,
                                                metodoRecepcion: e.target.value,
                                            },
                                        })
                                    }
                                    className="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-bold text-slate-800"
                                >
                                    <option value="Entrega Personal">Entrega Personal</option>
                                    <option value="Paquetería">Paquetería</option>
                                </select>
                                {order.checklistFM74_1.metodoRecepcion === 'Paquetería' && (
                                    <input
                                        type="text"
                                        placeholder="No. de guía (obligatorio)"
                                        value={order.checklistFM74_1.numeroGuia || ''}
                                        onChange={(e) =>
                                            setOrder({
                                                ...order,
                                                checklistFM74_1: {
                                                    ...order.checklistFM74_1,
                                                    numeroGuia: e.target.value,
                                                },
                                            })
                                        }
                                        className="w-full px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono"
                                    />
                                )}
                            </div>
                            <div className="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <span className="text-slate-500 block mb-1">Fecha de Recepción / SLA Entrega</span>
                                <div className="font-bold text-slate-800 text-sm">
                                    {order.fechaRecepcion} →{' '}
                                    <span className="text-emerald-700">
                                        {order.checklistFM74_1.fechaEstimadaTermino}
                                    </span>
                                </div>
                                <span className="text-slate-500 mt-1 block">SLA Estándar: 7 días naturales</span>
                            </div>
                            <div className="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <span className="text-slate-500 block mb-1">Recibido en Laboratorio por</span>
                                <div className="font-bold text-slate-800 text-sm">
                                    {order.checklistFM74_1.recibidoPor}
                                </div>
                                <span className="text-emerald-700 font-medium mt-1 block">
                                    ✓ Identificado con etiqueta de folio
                                </span>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div className="border border-slate-200 rounded-xl p-4">
                                <h3 className="font-bold text-sm text-slate-800 mb-3">
                                    1. Accesorios Recibidos con el Equipo
                                </h3>
                                <div className="space-y-2 text-xs">
                                    {[
                                        { key: 'cargador', label: 'Cargador / Base de carga' },
                                        { key: 'baterias', label: 'Batería(s) / Pack recargable' },
                                        { key: 'accesoriosCalibracion', label: 'Accesorios de calibración (copa / manguera)' },
                                        { key: 'certificadoAnterior', label: 'Copia de certificado de calibración anterior' },
                                        { key: 'documentacion', label: 'Documentación adicional (manual / software)' },
                                    ].map((acc) => (
                                        <label
                                            key={acc.key}
                                            className="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 cursor-pointer"
                                        >
                                            <span className="text-slate-700 font-medium">{acc.label}</span>
                                            <input
                                                type="checkbox"
                                                checked={Boolean(order.checklistFM74_1.accesorios[acc.key])}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        checklistFM74_1: {
                                                            ...order.checklistFM74_1,
                                                            accesorios: {
                                                                ...order.checklistFM74_1.accesorios,
                                                                [acc.key]: e.target.checked,
                                                            },
                                                        },
                                                    })
                                                }
                                                className="w-4 h-4 accent-blue-600"
                                            />
                                        </label>
                                    ))}
                                </div>
                            </div>

                            <div className="border border-slate-200 rounded-xl p-4">
                                <h3 className="font-bold text-sm text-slate-800 mb-3">
                                    2. Integridad Física (Revisión Previa)
                                </h3>
                                <div className="space-y-2 text-xs">
                                    {[
                                        { key: 'calibracionVencida', label: 'Fecha de calibración vencida' },
                                        { key: 'tornillosCompletos', label: 'Tornillos completos y sin violación' },
                                        { key: 'buenEstadoCarcasa', label: 'Buen estado físico de carcasa' },
                                        { key: 'equipoEnciende', label: 'Equipo enciende correctamente' },
                                        { key: 'buenEstadoPantalla', label: 'Buen estado de pantalla / display' },
                                    ].map((intg) => (
                                        <label
                                            key={intg.key}
                                            className="flex items-center justify-between p-2.5 rounded-lg bg-slate-50 hover:bg-slate-100 cursor-pointer"
                                        >
                                            <span className="text-slate-700 font-medium">{intg.label}</span>
                                            <input
                                                type="checkbox"
                                                checked={Boolean(order.checklistFM74_1.integridad[intg.key])}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        checklistFM74_1: {
                                                            ...order.checklistFM74_1,
                                                            integridad: {
                                                                ...order.checklistFM74_1.integridad,
                                                                [intg.key]: e.target.checked,
                                                            },
                                                        },
                                                    })
                                                }
                                                className="w-4 h-4 accent-emerald-600"
                                            />
                                        </label>
                                    ))}
                                </div>
                            </div>
                        </div>

                        {/* Evidencia Fotográfica */}
                        <div className="border border-slate-200 rounded-xl p-4 bg-slate-50/70">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                <div>
                                    <h3 className="font-bold text-sm text-slate-800 flex items-center gap-2">
                                        <Camera className="w-4 h-4 text-blue-600" />
                                        Reporte Fotográfico de Ingreso
                                    </h3>
                                    <p className="text-xs text-slate-500">
                                        Suba fotografías del detector desde cámara móvil o archivo local (almacenado en servidor).
                                    </p>
                                </div>
                                <div className="flex flex-wrap items-center gap-2">
                                    <input
                                        type="text"
                                        value={recepcionPhotoDesc}
                                        onChange={(e) => setRecepcionPhotoDesc(e.target.value)}
                                        placeholder="Descripción (ej. Carcasa frontal, pantalla...)"
                                        className="px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs w-60"
                                    />
                                    <input
                                        ref={photoInputRef}
                                        type="file"
                                        accept="image/*"
                                        onChange={(e) => handlePhotoUpload(e, 'RECEPCION')}
                                        className="hidden"
                                    />
                                    <button
                                        onClick={() => photoInputRef.current?.click()}
                                        disabled={uploadingPhoto}
                                        className="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold cursor-pointer disabled:opacity-60"
                                    >
                                        <Camera className="w-3.5 h-3.5" />
                                        <span>{uploadingPhoto ? 'Subiendo...' : 'Subir Fotografía'}</span>
                                    </button>
                                </div>
                            </div>

                            {(order.checklistFM74_1.evidencias || []).length > 0 ? (
                                <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                    {order.checklistFM74_1.evidencias.map((ev) => (
                                        <div
                                            key={ev.id}
                                            className="bg-white rounded-lg border border-slate-200 overflow-hidden group relative"
                                        >
                                            <a href={ev.url} target="_blank" rel="noreferrer">
                                                <img
                                                    src={ev.url}
                                                    alt={ev.descripcion}
                                                    className="w-full h-32 object-cover hover:opacity-95 transition-opacity"
                                                />
                                            </a>
                                            <div className="p-2 flex items-center justify-between gap-2">
                                                <span className="text-[11px] text-slate-700 truncate" title={ev.descripcion}>
                                                    {ev.descripcion}
                                                </span>
                                                <button
                                                    onClick={() => handleDeletePhoto(ev.id, 'RECEPCION')}
                                                    className="text-slate-400 hover:text-rose-600 shrink-0 cursor-pointer"
                                                    title="Eliminar fotografía"
                                                >
                                                    <Trash2 className="w-3.5 h-3.5" />
                                                </button>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <div className="text-xs text-slate-400 italic py-4 text-center border border-dashed border-slate-300 rounded-lg bg-white">
                                    Aún no se han cargado fotografías para este folio.
                                </div>
                            )}
                        </div>
                    </div>
                )}

                {/* PESTAÑA 3: DIAGNÓSTICO Y CONTROL DE MRC (FM74.2_0) */}
                {activeTab === 'diag' && (
                    <div className="space-y-6">
                        <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                                <div>
                                    <span className="text-xs font-mono font-semibold text-purple-700 bg-purple-50 px-2.5 py-1 rounded-md border border-purple-200">
                                        FORMATO CONTROLADO FM74.2_0
                                    </span>
                                    <h2 className="text-xl font-bold text-slate-900 mt-2">
                                        Diagnóstico Inicial (As-Found) y Validación de Trazabilidad MRC
                                    </h2>
                                    <p className="text-sm text-slate-500">
                                        Control automático de caducidad de cilindros patrón LINDE/CENAM y conversión de unidades %LEL → cmol·mol⁻¹.
                                    </p>
                                </div>
                                <div className="flex items-center gap-2 text-xs bg-emerald-50 text-emerald-800 border border-emerald-200 px-3 py-2 rounded-xl">
                                    <ShieldCheck className="w-4 h-4 text-emerald-600 shrink-0" />
                                    <span>Bloqueo activo contra cilindros MRC caducados</span>
                                </div>
                            </div>

                            {resultadosCanales.length === 0 ? (
                                <div className="mt-6 p-6 bg-slate-50 border border-dashed border-slate-300 rounded-xl text-center text-sm text-slate-500">
                                    Esta orden aún no tiene sensores/canales configurados en sesión de calibración. Configure los sensores del equipo desde el Panel Admin Filament.
                                </div>
                            ) : (
                                <div className="overflow-x-auto mt-6">
                                    <table className="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr className="bg-slate-900 text-white">
                                                <th className="py-2.5 px-3 rounded-tl-lg">Sensor</th>
                                                <th className="py-2.5 px-3">Cilindro Patrón (MRC / Lote / Caducidad)</th>
                                                <th className="py-2.5 px-3 text-right">Valor Cert.</th>
                                                <th className="py-2.5 px-3 text-right">±U (k=2)</th>
                                                <th className="py-2.5 px-3 text-right">Lectura Cruda</th>
                                                <th className="py-2.5 px-3 text-right">Lectura SI</th>
                                                <th className="py-2.5 px-3 text-right rounded-tr-lg">Error Inicial</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200">
                                            {resultadosCanales.map(({ channel, mrc, calc }) => {
                                                const isExpired =
                                                    new Date(mrc.caducidad) <= new Date(order.fechaCalibracion);
                                                return (
                                                    <tr key={channel.id} className="hover:bg-slate-50">
                                                        <td className="py-3 px-3 font-bold text-slate-900">
                                                            <div>{channel.nombreSensor}</div>
                                                            <span className="text-[11px] font-normal text-slate-500">
                                                                Unidad eq: {channel.unidadEquipo}
                                                            </span>
                                                        </td>
                                                        <td className="py-3 px-3">
                                                            <select
                                                                value={channel.mrcId}
                                                                onChange={(e) => {
                                                                    const selected = catalogoMrc.find(
                                                                        (m) => Number(m.id) === Number(e.target.value)
                                                                    );
                                                                    if (
                                                                        selected &&
                                                                        new Date(selected.caducidad) <=
                                                                            new Date(order.fechaCalibracion)
                                                                    ) {
                                                                        showToast(
                                                                            `BLOQUEO NORMATIVO: El cilindro ${selected.lote} caducó el ${selected.caducidad}. No puede usarse.`,
                                                                            'error'
                                                                        );
                                                                        return;
                                                                    }
                                                                    updateChannelField(
                                                                        channel.id,
                                                                        'mrcId',
                                                                        Number(e.target.value)
                                                                    );
                                                                }}
                                                                className={`w-full max-w-xs px-2.5 py-1.5 rounded-lg border text-xs font-medium ${
                                                                    isExpired
                                                                        ? 'bg-red-50 border-red-400 text-red-800'
                                                                        : 'bg-white border-slate-300 text-slate-800'
                                                                }`}
                                                            >
                                                                {catalogoMrc.map((item) => {
                                                                    const expired =
                                                                        new Date(item.caducidad) <=
                                                                        new Date(order.fechaCalibracion);
                                                                    return (
                                                                        <option
                                                                            key={item.id}
                                                                            value={item.id}
                                                                            disabled={expired}
                                                                        >
                                                                            {item.marca} {item.lote} • {item.gas} (Cad:{' '}
                                                                            {item.caducidad})
                                                                            {expired ? ' [CADUCADO]' : ''}
                                                                        </option>
                                                                    );
                                                                })}
                                                            </select>
                                                        </td>
                                                        <td className="py-3 px-3 text-right font-mono font-semibold text-slate-800">
                                                            {mrc.valorCertificado}{' '}
                                                            <span className="text-slate-400">{mrc.unidadSI}</span>
                                                        </td>
                                                        <td className="py-3 px-3 text-right font-mono text-slate-600">
                                                            ±{mrc.incertidumbreU}
                                                        </td>
                                                        <td className="py-3 px-3 text-right">
                                                            <input
                                                                type="number"
                                                                step="any"
                                                                value={channel.lecturaDiagnosticoCruda}
                                                                onChange={(e) =>
                                                                    updateChannelField(
                                                                        channel.id,
                                                                        'lecturaDiagnosticoCruda',
                                                                        parseFloat(e.target.value) || 0
                                                                    )
                                                                }
                                                                className="w-24 text-right px-2 py-1 border border-slate-300 rounded font-mono font-bold text-slate-900 bg-amber-50/40"
                                                            />
                                                            <span className="ml-1 text-slate-500">
                                                                {channel.unidadEquipo}
                                                            </span>
                                                        </td>
                                                        <td className="py-3 px-3 text-right font-mono font-semibold text-blue-700">
                                                            {channel.tieneConversionLEL
                                                                ? calc.diagSI.toFixed(6)
                                                                : calc.diagSI.toFixed(channel.decimalesReporte)}{' '}
                                                            <span className="text-[11px] text-slate-400">
                                                                {channel.unidadSI}
                                                            </span>
                                                        </td>
                                                        <td className="py-3 px-3 text-right font-mono font-bold">
                                                            <span
                                                                className={`px-2 py-0.5 rounded ${
                                                                    Math.abs(calc.errorInicial) <= mrc.incertidumbreU
                                                                        ? 'bg-emerald-50 text-emerald-700'
                                                                        : 'bg-amber-50 text-amber-700'
                                                                }`}
                                                            >
                                                                {calc.errorInicial >= 0 ? '+' : ''}
                                                                {channel.tieneConversionLEL
                                                                    ? calc.errorInicial.toFixed(6)
                                                                    : calc.errorInicial.toFixed(
                                                                          channel.decimalesReporte
                                                                      )}
                                                            </span>
                                                        </td>
                                                    </tr>
                                                );
                                            })}
                                        </tbody>
                                    </table>
                                </div>
                            )}

                            <div className="mt-6 grid grid-cols-1 md:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl border border-slate-200 text-xs">
                                <div>
                                    <span className="font-bold text-slate-800 block mb-2">
                                        Medidas Correctivas Requeridas Post-Diagnóstico:
                                    </span>
                                    <div className="flex flex-wrap gap-4">
                                        <label className="flex items-center gap-2 cursor-pointer">
                                            <input
                                                type="checkbox"
                                                checked={Boolean(order.diagnosticoFM74_2.correccionExterna)}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        diagnosticoFM74_2: {
                                                            ...order.diagnosticoFM74_2,
                                                            correccionExterna: e.target.checked,
                                                        },
                                                    })
                                                }
                                                className="w-4 h-4 accent-purple-600"
                                            />
                                            <span>Mantenimiento Parte Externa (Carcasa/Bomba/Filtros)</span>
                                        </label>
                                        <label className="flex items-center gap-2 cursor-pointer">
                                            <input
                                                type="checkbox"
                                                checked={Boolean(order.diagnosticoFM74_2.correccionInterna)}
                                                onChange={(e) =>
                                                    setOrder({
                                                        ...order,
                                                        diagnosticoFM74_2: {
                                                            ...order.diagnosticoFM74_2,
                                                            correccionInterna: e.target.checked,
                                                        },
                                                    })
                                                }
                                                className="w-4 h-4 accent-purple-600"
                                            />
                                            <span>Mantenimiento Parte Interna (Reemplazo de Sensor)</span>
                                        </label>
                                    </div>
                                </div>
                                <div>
                                    <label className="font-bold text-slate-800 block mb-1">
                                        Observaciones Técnicas:
                                    </label>
                                    <input
                                        type="text"
                                        value={order.diagnosticoFM74_2.observaciones}
                                        onChange={(e) =>
                                            setOrder({
                                                ...order,
                                                diagnosticoFM74_2: {
                                                    ...order.diagnosticoFM74_2,
                                                    observaciones: e.target.value,
                                                },
                                            })
                                        }
                                        className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg"
                                    />
                                </div>
                            </div>

                            {/* Reporte Fotográfico de Diagnóstico (FM74.2_0) */}
                            <div className="mt-6 border border-purple-200 rounded-xl p-4 bg-purple-50/40">
                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-3">
                                    <div>
                                        <h3 className="font-bold text-sm text-slate-900 flex items-center gap-2">
                                            <Camera className="w-4 h-4 text-purple-600" />
                                            Evidencia Fotográfica de Diagnóstico (FM74.2_0)
                                        </h3>
                                        <p className="text-xs text-slate-500">
                                            Registre fotos de lecturas As-Found en pantalla, estado de celdas/sensores, filtros, bomba o daños internos detectados.
                                        </p>
                                    </div>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <input
                                            type="text"
                                            value={diagPhotoDesc}
                                            onChange={(e) => setDiagPhotoDesc(e.target.value)}
                                            placeholder="Descripción (ej. Lectura inicial, celda O2, filtro...)"
                                            className="px-3 py-2 bg-white border border-slate-300 rounded-xl text-xs w-64"
                                        />
                                        <input
                                            ref={diagPhotoInputRef}
                                            type="file"
                                            accept="image/*"
                                            onChange={(e) => handlePhotoUpload(e, 'DIAGNOSTICO')}
                                            className="hidden"
                                        />
                                        <button
                                            onClick={() => diagPhotoInputRef.current?.click()}
                                            disabled={uploadingDiagPhoto}
                                            className="flex items-center gap-2 px-3.5 py-2 rounded-xl bg-purple-600 hover:bg-purple-700 text-white text-xs font-bold cursor-pointer disabled:opacity-60"
                                        >
                                            <Camera className="w-3.5 h-3.5" />
                                            <span>{uploadingDiagPhoto ? 'Subiendo...' : 'Subir Foto Diagnóstico'}</span>
                                        </button>
                                    </div>
                                </div>

                                {(order.diagnosticoFM74_2.evidencias || []).length > 0 ? (
                                    <div className="grid grid-cols-2 sm:grid-cols-4 gap-3">
                                        {order.diagnosticoFM74_2.evidencias.map((ev) => (
                                            <div
                                                key={ev.id}
                                                className="bg-white rounded-lg border border-purple-200 overflow-hidden shadow-xs"
                                            >
                                                <a href={ev.url} target="_blank" rel="noreferrer">
                                                    <img
                                                        src={ev.url}
                                                        alt={ev.descripcion}
                                                        className="w-full h-32 object-cover hover:opacity-95 transition-opacity"
                                                    />
                                                </a>
                                                <div className="p-2 flex items-center justify-between gap-2">
                                                    <div className="min-w-0">
                                                        <div className="text-[11px] font-medium text-slate-800 truncate" title={ev.descripcion}>
                                                            {ev.descripcion}
                                                        </div>
                                                        {ev.fecha && (
                                                            <div className="text-[10px] font-mono text-slate-400">
                                                                {ev.fecha}
                                                            </div>
                                                        )}
                                                    </div>
                                                    <button
                                                        onClick={() => handleDeletePhoto(ev.id, 'DIAGNOSTICO')}
                                                        className="text-slate-400 hover:text-rose-600 shrink-0 cursor-pointer"
                                                        title="Eliminar fotografía"
                                                    >
                                                        <Trash2 className="w-3.5 h-3.5" />
                                                    </button>
                                                </div>
                                            </div>
                                        ))}
                                    </div>
                                ) : (
                                    <div className="text-xs text-slate-500 italic py-4 text-center border border-dashed border-purple-300 rounded-lg bg-white">
                                        Aún no se han cargado fotografías de diagnóstico para el folio {order.folio}.
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                )}

                {/* PESTAÑA 4: COTIZACIÓN INTEGRADA (FA71.2_0) */}
                {activeTab === 'cot' && (
                    <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-6">
                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                            <div>
                                <span className="text-xs font-mono font-semibold text-amber-700 bg-amber-50 px-2.5 py-1 rounded-md border border-amber-200">
                                    FORMATO CONTROLADO FA71.2_0
                                </span>
                                <h2 className="text-xl font-bold text-slate-900 mt-2">
                                    Cotización Comercial Integrada (Reemplazo de URL Externa)
                                </h2>
                                <p className="text-sm text-slate-500">
                                    Vinculada directamente al diagnóstico técnico del folio {order.folio} para aprobación del cliente.
                                </p>
                            </div>
                            <div className="flex items-center gap-3">
                                <div className="text-right">
                                    <span className="text-xs text-slate-500 block">No. Cotización</span>
                                    <span className="font-mono font-bold text-slate-900">
                                        {order.cotizacionFA71_2.numeroCotizacion}
                                    </span>
                                </div>
                                <select
                                    value={order.cotizacionFA71_2.estatus}
                                    onChange={(e) => {
                                        setOrder({
                                            ...order,
                                            cotizacionFA71_2: {
                                                ...order.cotizacionFA71_2,
                                                estatus: e.target.value,
                                            },
                                        });
                                        showToast(`Estatus de cotización actualizado a: ${e.target.value}`);
                                    }}
                                    className="px-3 py-2 rounded-xl border border-emerald-300 bg-emerald-50 text-emerald-900 text-xs font-bold"
                                >
                                    <option value="Pendiente">Pendiente de Aprobación</option>
                                    <option value="Aprobada">✓ Aprobada por Cliente</option>
                                    <option value="Rechazada">✕ Rechazada</option>
                                </select>
                            </div>
                        </div>

                        <div className="overflow-x-auto">
                            <table className="w-full text-left border-collapse text-xs">
                                <thead>
                                    <tr className="bg-slate-100 text-slate-700 border-b border-slate-200">
                                        <th className="py-2.5 px-3">#</th>
                                        <th className="py-2.5 px-3">Concepto del Servicio / Refacción</th>
                                        <th className="py-2.5 px-3 text-center">Cant.</th>
                                        <th className="py-2.5 px-3 text-right">Precio Unitario (MXN)</th>
                                        <th className="py-2.5 px-3 text-right">Importe (MXN)</th>
                                        <th className="py-2.5 px-2"></th>
                                    </tr>
                                </thead>
                                <tbody className="divide-y divide-slate-200">
                                    {(order.cotizacionFA71_2.partidas || []).map((p, i) => (
                                        <tr key={p.id}>
                                            <td className="py-2.5 px-3 font-mono text-slate-500">{i + 1}</td>
                                            <td className="py-2.5 px-3">
                                                <input
                                                    type="text"
                                                    value={p.concepto}
                                                    onChange={(e) => updatePartida(p.id, 'concepto', e.target.value)}
                                                    className="w-full px-2 py-1 border border-slate-200 rounded font-medium text-slate-800"
                                                />
                                            </td>
                                            <td className="py-2.5 px-3 text-center">
                                                <input
                                                    type="number"
                                                    min="1"
                                                    value={p.cantidad}
                                                    onChange={(e) =>
                                                        updatePartida(p.id, 'cantidad', Number(e.target.value) || 1)
                                                    }
                                                    className="w-16 text-center px-2 py-1 border border-slate-200 rounded font-mono"
                                                />
                                            </td>
                                            <td className="py-2.5 px-3 text-right">
                                                <input
                                                    type="number"
                                                    step="0.01"
                                                    value={p.precioUnitario}
                                                    onChange={(e) =>
                                                        updatePartida(
                                                            p.id,
                                                            'precioUnitario',
                                                            parseFloat(e.target.value) || 0
                                                        )
                                                    }
                                                    className="w-28 text-right px-2 py-1 border border-slate-200 rounded font-mono"
                                                />
                                            </td>
                                            <td className="py-2.5 px-3 text-right font-mono font-semibold">
                                                $
                                                {(Number(p.cantidad) * Number(p.precioUnitario)).toLocaleString(
                                                    'es-MX',
                                                    { minimumFractionDigits: 2 }
                                                )}
                                            </td>
                                            <td className="py-2.5 px-2 text-right">
                                                <button
                                                    onClick={() => removePartida(p.id)}
                                                    className="p-1 text-slate-400 hover:text-rose-600 cursor-pointer"
                                                    title="Eliminar partida"
                                                >
                                                    <Trash2 className="w-3.5 h-3.5" />
                                                </button>
                                            </td>
                                        </tr>
                                    ))}
                                </tbody>
                            </table>
                        </div>

                        <div className="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
                            <button
                                onClick={addPartida}
                                className="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-bold cursor-pointer self-start"
                            >
                                <Plus className="w-3.5 h-3.5" />
                                <span>Agregar Partida</span>
                            </button>

                            <div className="w-full sm:w-72 bg-slate-50 rounded-xl p-4 border border-slate-200 space-y-2 text-xs">
                                <div className="flex justify-between text-slate-600">
                                    <span>Subtotal:</span>
                                    <span className="font-mono">
                                        ${totalesCotizacion.subtotal.toLocaleString('es-MX', { minimumFractionDigits: 2 })}
                                    </span>
                                </div>
                                <div className="flex justify-between text-slate-600">
                                    <span>IVA (16%):</span>
                                    <span className="font-mono">
                                        ${totalesCotizacion.iva.toLocaleString('es-MX', { minimumFractionDigits: 2 })}
                                    </span>
                                </div>
                                <div className="flex justify-between text-sm font-bold text-slate-900 pt-2 border-t border-slate-200">
                                    <span>Total MXN:</span>
                                    <span className="font-mono text-emerald-700">
                                        ${totalesCotizacion.total.toLocaleString('es-MX', { minimumFractionDigits: 2 })}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                )}

                {/* PESTAÑA 5: MOTOR METROLÓGICO EN VIVO Y PRESUPUESTO GUM (FM72.1_1) */}
                {activeTab === 'datosC' && (
                    <div className="space-y-6">
                        <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                            <div className="flex flex-col lg:flex-row lg:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                                <div>
                                    <div className="flex flex-wrap items-center gap-2">
                                        <span className="text-xs font-mono font-semibold text-emerald-700 bg-emerald-50 px-2.5 py-1 rounded-md border border-emerald-200">
                                            HOJA DE TRABAJO FM72.1_1 • MOTOR GUM JCGM-100:2008
                                        </span>
                                        <span className="text-xs font-medium text-blue-700 bg-blue-50 px-2.5 py-1 rounded-md border border-blue-200">
                                            Bug de contribuciones Excel corregido (∑ = 100.0%)
                                        </span>
                                    </div>
                                    <h2 className="text-xl font-bold text-slate-900 mt-2">
                                        Captura de Calibración en Vivo y Presupuesto de Incertidumbre
                                    </h2>
                                    <p className="text-sm text-slate-500">
                                        Modifique las lecturas{' '}
                                        <code className="font-mono bg-slate-100 px-1 rounded">L1, L2, L3</code> o las
                                        condiciones ambientales para recalcular en tiempo real errores e incertidumbre expandida ±U (k=2).
                                    </p>
                                </div>

                                <div className="flex items-center gap-2">
                                    <button
                                        onClick={handleToggleLockAndEmit}
                                        disabled={locking}
                                        className={`flex items-center gap-2 px-4 py-2.5 rounded-xl text-xs font-bold shadow-sm transition-all cursor-pointer disabled:opacity-60 ${
                                            calibracionBloqueada
                                                ? 'bg-emerald-600 text-white hover:bg-emerald-700'
                                                : 'bg-slate-900 text-white hover:bg-slate-800'
                                        }`}
                                    >
                                        {calibracionBloqueada ? (
                                            <>
                                                <Lock className="w-4 h-4" />
                                                <span>Autorizado y Bloqueado</span>
                                            </>
                                        ) : (
                                            <>
                                                <Unlock className="w-4 h-4" />
                                                <span>{locking ? 'Autorizando...' : 'Firmar, Autorizar y Emitir'}</span>
                                            </>
                                        )}
                                    </button>
                                </div>
                            </div>

                            {/* Condiciones Ambientales */}
                            <div className="grid grid-cols-1 md:grid-cols-3 gap-4 mt-5">
                                <div className="bg-slate-50 rounded-xl p-4 border border-slate-200">
                                    <div className="flex items-center justify-between mb-2">
                                        <span className="flex items-center gap-1.5 text-xs font-bold text-slate-700">
                                            <Thermometer className="w-4 h-4 text-rose-500" />
                                            Temperatura Ambiente (°C)
                                        </span>
                                        <span className="text-xs font-mono font-bold bg-white px-2 py-0.5 rounded border border-slate-200 text-slate-900">
                                            Prom: {promediosAmbientales.tempProm} °C
                                        </span>
                                    </div>
                                    <div className="grid grid-cols-2 gap-2 text-xs">
                                        <div>
                                            <label className="text-[11px] text-slate-500 block">Inicial (°C)</label>
                                            <input
                                                type="number"
                                                step="0.1"
                                                disabled={calibracionBloqueada}
                                                value={order.condicionesAmbientales.tempInicial}
                                                onChange={(e) => updateAmbiental('tempInicial', e.target.value)}
                                                className="w-full mt-0.5 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono font-semibold disabled:bg-slate-100"
                                            />
                                        </div>
                                        <div>
                                            <label className="text-[11px] text-slate-500 block">Final (°C)</label>
                                            <input
                                                type="number"
                                                step="0.1"
                                                disabled={calibracionBloqueada}
                                                value={order.condicionesAmbientales.tempFinal}
                                                onChange={(e) => updateAmbiental('tempFinal', e.target.value)}
                                                className="w-full mt-0.5 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono font-semibold disabled:bg-slate-100"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div className="bg-slate-50 rounded-xl p-4 border border-slate-200">
                                    <div className="flex items-center justify-between mb-2">
                                        <span className="flex items-center gap-1.5 text-xs font-bold text-slate-700">
                                            <Droplets className="w-4 h-4 text-sky-500" />
                                            Humedad Relativa (%)
                                        </span>
                                        <span className="text-xs font-mono font-bold bg-white px-2 py-0.5 rounded border border-slate-200 text-slate-900">
                                            Prom: {promediosAmbientales.humedadProm} %
                                        </span>
                                    </div>
                                    <div className="grid grid-cols-2 gap-2 text-xs">
                                        <div>
                                            <label className="text-[11px] text-slate-500 block">Inicial (%)</label>
                                            <input
                                                type="number"
                                                step="0.1"
                                                disabled={calibracionBloqueada}
                                                value={order.condicionesAmbientales.humedadInicial}
                                                onChange={(e) => updateAmbiental('humedadInicial', e.target.value)}
                                                className="w-full mt-0.5 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono font-semibold disabled:bg-slate-100"
                                            />
                                        </div>
                                        <div>
                                            <label className="text-[11px] text-slate-500 block">Final (%)</label>
                                            <input
                                                type="number"
                                                step="0.1"
                                                disabled={calibracionBloqueada}
                                                value={order.condicionesAmbientales.humedadFinal}
                                                onChange={(e) => updateAmbiental('humedadFinal', e.target.value)}
                                                className="w-full mt-0.5 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono font-semibold disabled:bg-slate-100"
                                            />
                                        </div>
                                    </div>
                                </div>

                                <div className="bg-slate-50 rounded-xl p-4 border border-slate-200">
                                    <div className="flex items-center justify-between mb-2">
                                        <span className="flex items-center gap-1.5 text-xs font-bold text-slate-700">
                                            <Gauge className="w-4 h-4 text-indigo-500" />
                                            Presión Atmosférica (hPa)
                                        </span>
                                        <span className="text-xs font-mono font-bold bg-white px-2 py-0.5 rounded border border-slate-200 text-slate-900">
                                            Prom: {promediosAmbientales.presionProm} hPa
                                        </span>
                                    </div>
                                    <div className="grid grid-cols-2 gap-2 text-xs">
                                        <div>
                                            <label className="text-[11px] text-slate-500 block">Inicial (hPa)</label>
                                            <input
                                                type="number"
                                                step="0.1"
                                                disabled={calibracionBloqueada}
                                                value={order.condicionesAmbientales.presionInicial}
                                                onChange={(e) => updateAmbiental('presionInicial', e.target.value)}
                                                className="w-full mt-0.5 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono font-semibold disabled:bg-slate-100"
                                            />
                                        </div>
                                        <div>
                                            <label className="text-[11px] text-slate-500 block">Final (hPa)</label>
                                            <input
                                                type="number"
                                                step="0.1"
                                                disabled={calibracionBloqueada}
                                                value={order.condicionesAmbientales.presionFinal}
                                                onChange={(e) => updateAmbiental('presionFinal', e.target.value)}
                                                className="w-full mt-0.5 px-2.5 py-1.5 bg-white border border-slate-300 rounded-lg font-mono font-semibold disabled:bg-slate-100"
                                            />
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {/* Tabla Interactiva de Mediciones (L1, L2, L3) */}
                        <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                            <div className="flex items-center justify-between mb-4">
                                <h3 className="text-base font-bold text-slate-900">
                                    1. Mediciones de Calibración (3 Repeticiones por Canal) y Conversión de Escala
                                </h3>
                                <span className="text-xs text-slate-500">
                                    Edite L1, L2 o L3 para observar el recálculo GUM instantáneo
                                </span>
                            </div>

                            {resultadosCanales.length === 0 ? (
                                <div className="p-6 bg-slate-50 border border-dashed border-slate-300 rounded-xl text-center text-sm text-slate-500">
                                    No hay canales de medición registrados para esta orden.
                                </div>
                            ) : (
                                <div className="overflow-x-auto">
                                    <table className="w-full text-left border-collapse text-xs">
                                        <thead>
                                            <tr className="bg-slate-900 text-white">
                                                <th className="py-2.5 px-3 rounded-tl-lg">Sensor / MRC</th>
                                                <th className="py-2.5 px-2 text-right">Patrón SI</th>
                                                <th className="py-2.5 px-2 text-center bg-slate-800">L1 (Equipo)</th>
                                                <th className="py-2.5 px-2 text-center bg-slate-800">L2 (Equipo)</th>
                                                <th className="py-2.5 px-2 text-center bg-slate-800">L3 (Equipo)</th>
                                                <th className="py-2.5 px-3 text-right">Promedio Lp (SI)</th>
                                                <th className="py-2.5 px-3 text-right">Error Prom.</th>
                                                <th className="py-2.5 px-3 text-right rounded-tr-lg bg-emerald-900">
                                                    ±U (k=2)
                                                </th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200">
                                            {resultadosCanales.map(({ channel, mrc, calc }) => (
                                                <tr key={channel.id} className="hover:bg-slate-50">
                                                    <td className="py-3 px-3">
                                                        <div className="font-bold text-slate-900">
                                                            {channel.nombreSensor}
                                                        </div>
                                                        <div className="text-[11px] text-slate-500">
                                                            Lote {mrc.lote} • Res: {channel.resolucionEquipo}{' '}
                                                            {channel.unidadEquipo}
                                                        </div>
                                                        {channel.tieneConversionLEL && (
                                                            <span className="inline-block mt-0.5 text-[10px] bg-blue-50 text-blue-700 border border-blue-200 px-1.5 py-0.5 rounded font-mono">
                                                                Conv: %LEL → cmol·mol⁻¹
                                                            </span>
                                                        )}
                                                    </td>
                                                    <td className="py-3 px-2 text-right font-mono font-semibold text-slate-700">
                                                        {mrc.valorCertificado}
                                                        <span className="block text-[10px] text-slate-400">
                                                            {mrc.unidadSI}
                                                        </span>
                                                    </td>
                                                    {['l1Cruda', 'l2Cruda', 'l3Cruda'].map((field) => (
                                                        <td key={field} className="py-3 px-2 text-center bg-amber-50/30">
                                                            <input
                                                                type="number"
                                                                step="any"
                                                                disabled={calibracionBloqueada}
                                                                value={channel[field]}
                                                                onChange={(e) =>
                                                                    updateChannelField(
                                                                        channel.id,
                                                                        field,
                                                                        parseFloat(e.target.value) || 0
                                                                    )
                                                                }
                                                                className="w-20 text-center px-2 py-1.5 border border-slate-300 focus:border-emerald-500 focus:ring-2 focus:ring-emerald-200 rounded-lg font-mono font-bold text-slate-900 bg-white disabled:bg-slate-100"
                                                            />
                                                            <span className="block text-[10px] text-slate-400 mt-0.5">
                                                                {channel.unidadEquipo}
                                                            </span>
                                                        </td>
                                                    ))}
                                                    <td className="py-3 px-3 text-right font-mono font-bold text-slate-900">
                                                        {calc.lp.toFixed(channel.decimalesReporte)}
                                                        <span className="block text-[10px] font-normal text-slate-400">
                                                            {channel.unidadSI}
                                                        </span>
                                                    </td>
                                                    <td className="py-3 px-3 text-right font-mono font-bold">
                                                        <span
                                                            className={`px-2 py-0.5 rounded ${
                                                                Math.abs(calc.errorPromedio) <= calc.U
                                                                    ? 'bg-emerald-50 text-emerald-700'
                                                                    : 'bg-rose-50 text-rose-700'
                                                            }`}
                                                        >
                                                            {calc.errorPromedio >= 0 ? '+' : ''}
                                                            {calc.errorPromedio.toFixed(channel.decimalesReporte)}
                                                        </span>
                                                    </td>
                                                    <td className="py-3 px-3 text-right font-mono font-bold text-emerald-800 bg-emerald-50/50">
                                                        ±{calc.U.toFixed(2)}
                                                        <span className="block text-[10px] font-normal text-emerald-600">
                                                            {channel.unidadSI}
                                                        </span>
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            )}
                        </div>

                        {/* Presupuesto GUM Detallado */}
                        {resultadosCanales.length > 0 && (
                            <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6">
                                <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-2 mb-4">
                                    <div>
                                        <h3 className="text-base font-bold text-slate-900">
                                            2. Presupuesto de Incertidumbre Detallado (GUM / JCGM 100:2008)
                                        </h3>
                                        <p className="text-xs text-slate-500">
                                            Evaluación de componentes: MRC (Normal, k=2), Repetibilidad (Tipo A) y Resolución del Ítem (Rectangular, ÷2√3).
                                        </p>
                                    </div>
                                    <span className="inline-flex items-center gap-1.5 text-xs font-semibold text-emerald-700 bg-emerald-50 px-3 py-1.5 rounded-lg border border-emerald-200">
                                        <CheckCircle2 className="w-4 h-4" />
                                        Validación de Suma de Contribuciones: 100.0% en todos los canales
                                    </span>
                                </div>

                                <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                                    {resultadosCanales.map(({ channel, mrc, calc }) => (
                                        <div
                                            key={channel.id}
                                            className="border border-slate-200 rounded-xl p-4 bg-slate-50/60 flex flex-col justify-between"
                                        >
                                            <div>
                                                <div className="flex items-center justify-between pb-2 border-b border-slate-200">
                                                    <span className="font-bold text-sm text-slate-900">
                                                        {channel.nombreSensor}
                                                    </span>
                                                    <span className="text-[11px] font-mono bg-slate-200 text-slate-700 px-2 py-0.5 rounded">
                                                        Patrón: {mrc.valorCertificado} {mrc.unidadSI}
                                                    </span>
                                                </div>

                                                <div className="mt-3 space-y-2 text-xs">
                                                    <div className="flex justify-between items-center">
                                                        <span className="text-slate-600">
                                                            u<sub>MRC</sub> (Normal, k={mrc.k}):
                                                        </span>
                                                        <span className="font-mono font-semibold text-slate-800">
                                                            {calc.uMRC.toFixed(5)}{' '}
                                                            <span className="text-emerald-700 font-bold">
                                                                ({calc.contribMRC.toFixed(1)}%)
                                                            </span>
                                                        </span>
                                                    </div>
                                                    <div className="flex justify-between items-center">
                                                        <span className="text-slate-600">
                                                            u<sub>rep</sub> (Tipo A, n=3):
                                                        </span>
                                                        <span className="font-mono font-semibold text-slate-800">
                                                            {calc.uRep.toFixed(5)}{' '}
                                                            <span className="text-blue-700 font-bold">
                                                                ({calc.contribRep.toFixed(1)}%)
                                                            </span>
                                                        </span>
                                                    </div>
                                                    <div className="flex justify-between items-center">
                                                        <span className="text-slate-600">
                                                            u<sub>res</sub> (Rectangular):
                                                        </span>
                                                        <span className="font-mono font-semibold text-slate-800">
                                                            {calc.uRes.toFixed(5)}{' '}
                                                            <span className="text-purple-700 font-bold">
                                                                ({calc.contribRes.toFixed(1)}%)
                                                            </span>
                                                        </span>
                                                    </div>

                                                    <div className="w-full h-2 rounded-full bg-slate-200 overflow-hidden flex mt-2">
                                                        <div
                                                            style={{ width: `${calc.contribMRC}%` }}
                                                            className="bg-emerald-500 h-full"
                                                            title={`MRC: ${calc.contribMRC.toFixed(1)}%`}
                                                        />
                                                        <div
                                                            style={{ width: `${calc.contribRep}%` }}
                                                            className="bg-blue-500 h-full"
                                                            title={`Repetibilidad: ${calc.contribRep.toFixed(1)}%`}
                                                        />
                                                        <div
                                                            style={{ width: `${calc.contribRes}%` }}
                                                            className="bg-purple-500 h-full"
                                                            title={`Resolución: ${calc.contribRes.toFixed(1)}%`}
                                                        />
                                                    </div>
                                                </div>
                                            </div>

                                            <div className="mt-4 pt-3 border-t border-slate-200 flex items-center justify-between text-xs">
                                                <div>
                                                    <span className="text-slate-500 block text-[10px]">
                                                        Combinada uc
                                                    </span>
                                                    <span className="font-mono font-semibold text-slate-800">
                                                        {calc.uc.toFixed(5)}
                                                    </span>
                                                </div>
                                                <div className="text-center">
                                                    <span className="text-slate-500 block text-[10px]">
                                                        ∑ Contrib.
                                                    </span>
                                                    <span className="font-mono font-bold text-emerald-700">
                                                        {calc.sumaContrib.toFixed(1)}%
                                                    </span>
                                                </div>
                                                <div className="text-right">
                                                    <span className="text-slate-500 block text-[10px]">
                                                        Expandida U (k=2)
                                                    </span>
                                                    <span className="font-mono font-bold text-sm text-slate-900">
                                                        ±{calc.U.toFixed(2)}
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </div>
                        )}
                    </div>
                )}

                {/* PESTAÑA 6: CERTIFICADO OFICIAL IMPRIMIBLE (FM78.1_0) */}
                {activeTab === 'cert' && (
                    <div className="space-y-4">
                        <div className="no-print bg-white rounded-2xl shadow-sm border border-slate-200 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                            <div className="flex items-center gap-3">
                                <div className="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center">
                                    <Award className="w-5 h-5" />
                                </div>
                                <div>
                                    <h2 className="text-sm font-bold text-slate-900">
                                        Vista Previa Oficial del Certificado de Calibración (FM78.1_0)
                                    </h2>
                                    <p className="text-xs text-slate-500">
                                        Documento consolidado automáticamente desde FA71.1_0, FM74.2_0 y FM72.1_1 con verificación QR real.
                                    </p>
                                </div>
                            </div>
                            <div className="flex items-center gap-2">
                                <a
                                    href={verifyUrl}
                                    target="_blank"
                                    rel="noreferrer"
                                    className="flex items-center gap-1.5 px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 border border-emerald-200 rounded-xl text-xs font-bold transition-colors"
                                >
                                    <ExternalLink className="w-3.5 h-3.5" />
                                    <span>Abrir Portal QR</span>
                                </a>
                                <button
                                    onClick={() => window.print()}
                                    className="flex items-center gap-2 px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold shadow-sm transition-colors cursor-pointer"
                                >
                                    <Printer className="w-4 h-4" />
                                    <span>Imprimir / Guardar PDF</span>
                                </button>
                            </div>
                        </div>

                        <div
                            id="printable-certificate"
                            className="bg-white rounded-2xl shadow-md border border-slate-300 p-6 sm:p-10 max-w-5xl mx-auto text-slate-900"
                        >
                            {/* Encabezado Institucional */}
                            <div className="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 pb-5 border-b-2 border-slate-900">
                                <div className="flex items-center gap-3.5">
                                    <div className="w-14 h-14 rounded-xl bg-slate-900 text-emerald-400 flex flex-col items-center justify-center font-extrabold tracking-tight border-2 border-emerald-500">
                                        <span className="text-lg leading-none">ES</span>
                                        <span className="text-[8px] text-white tracking-widest mt-0.5">SAFETY</span>
                                    </div>
                                    <div>
                                        <h1 className="text-lg font-extrabold tracking-tight text-slate-900 uppercase">
                                            Enjoy Safety, S.A. de C.V.
                                        </h1>
                                        <p className="text-xs font-semibold text-emerald-700">
                                            Laboratorio de Calibración • Área: Análisis de Gases
                                        </p>
                                        <p className="text-[11px] text-slate-500">
                                            RFC: ESA1409194B5 • Acreditación ISO/IEC 17025 • Trazabilidad Nacional CENAM
                                        </p>
                                    </div>
                                </div>

                                <div className="text-left sm:text-right bg-slate-50 px-4 py-2.5 rounded-xl border border-slate-300">
                                    <div className="text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                        Certificado de Calibración No.
                                    </div>
                                    <div className="text-xl font-mono font-extrabold text-slate-900">
                                        {order.folio}
                                    </div>
                                    <div className="text-[10px] font-mono text-slate-500">Formato: FM78.1_0</div>
                                </div>
                            </div>

                            {/* Bloque 1: Cliente e Instrumento */}
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5 text-xs">
                                <div className="border border-slate-300 rounded-lg p-3.5">
                                    <h3 className="font-bold uppercase text-[11px] tracking-wider text-slate-500 border-b border-slate-200 pb-1 mb-2">
                                        1. Datos del Solicitante / Cliente
                                    </h3>
                                    <p className="font-bold text-slate-900 text-sm">{order.cliente.razonSocial}</p>
                                    <p className="text-slate-600 mt-1">
                                        {order.cliente.calle}, Col. {order.cliente.colonia}, {order.cliente.municipio},{' '}
                                        {order.cliente.estado}, C.P. {order.cliente.cp}
                                    </p>
                                    <div className="mt-2 pt-2 border-t border-slate-100 flex justify-between text-[11px]">
                                        <span>
                                            <strong>RFC:</strong> <span className="font-mono">{order.cliente.rfc}</span>
                                        </span>
                                        <span>
                                            <strong>Atención:</strong> {order.contacto.nombre}
                                        </span>
                                    </div>
                                </div>

                                <div className="border border-slate-300 rounded-lg p-3.5">
                                    <h3 className="font-bold uppercase text-[11px] tracking-wider text-slate-500 border-b border-slate-200 pb-1 mb-2">
                                        2. Identificación del Instrumento Calibrado
                                    </h3>
                                    <div className="grid grid-cols-2 gap-y-1.5 text-xs">
                                        <div>
                                            <span className="text-slate-500">Instrumento:</span>{' '}
                                            <strong>{order.equipo.descripcion}</strong>
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Tipo:</span>{' '}
                                            <strong>{order.equipo.tipo}</strong>
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Marca:</span>{' '}
                                            <strong>{order.equipo.marca}</strong>
                                        </div>
                                        <div>
                                            <span className="text-slate-500">Modelo:</span>{' '}
                                            <strong>{order.equipo.modelo}</strong>
                                        </div>
                                        <div>
                                            <span className="text-slate-500">No. Serie:</span>{' '}
                                            <strong className="font-mono">{order.equipo.serie}</strong>
                                        </div>
                                        <div>
                                            <span className="text-slate-500">ID Interno:</span>{' '}
                                            <strong className="font-mono">{order.equipo.idInterno}</strong>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            {/* Bloque 2: Fechas y Condiciones Ambientales Promedio */}
                            <div className="grid grid-cols-2 sm:grid-cols-6 gap-2 mt-4 bg-slate-50 border border-slate-300 rounded-lg p-3 text-center text-xs">
                                <div>
                                    <span className="block text-[10px] text-slate-500 uppercase">Recepción</span>
                                    <strong className="font-mono">{order.fechaRecepcion}</strong>
                                </div>
                                <div>
                                    <span className="block text-[10px] text-slate-500 uppercase">Calibración</span>
                                    <strong className="font-mono">{order.fechaCalibracion}</strong>
                                </div>
                                <div>
                                    <span className="block text-[10px] text-slate-500 uppercase">Próx. Sugerida</span>
                                    <strong className="font-mono text-emerald-800">
                                        {order.fechaProximaSugerida}
                                    </strong>
                                </div>
                                <div>
                                    <span className="block text-[10px] text-slate-500 uppercase">Temp. Promedio</span>
                                    <strong className="font-mono">{promediosAmbientales.tempProm} °C</strong>
                                </div>
                                <div>
                                    <span className="block text-[10px] text-slate-500 uppercase">Humedad Rel.</span>
                                    <strong className="font-mono">{promediosAmbientales.humedadProm} %</strong>
                                </div>
                                <div>
                                    <span className="block text-[10px] text-slate-500 uppercase">Presión Atm.</span>
                                    <strong className="font-mono">{promediosAmbientales.presionProm} hPa</strong>
                                </div>
                            </div>

                            {/* Bloque 3: Trazabilidad MRC */}
                            <div className="mt-5">
                                <h3 className="font-bold uppercase text-[11px] tracking-wider text-slate-700 mb-2">
                                    3. Patrones de Referencia Utilizados (Materiales de Referencia Certificados - MRC)
                                </h3>
                                <div className="overflow-x-auto border border-slate-300 rounded-lg">
                                    <table className="w-full text-left border-collapse text-[11px]">
                                        <thead>
                                            <tr className="bg-slate-800 text-white">
                                                <th className="py-1.5 px-2.5">Sensor / Gas</th>
                                                <th className="py-1.5 px-2.5">Marca</th>
                                                <th className="py-1.5 px-2.5">No. Lote</th>
                                                <th className="py-1.5 px-2.5 text-right">Valor Certificado</th>
                                                <th className="py-1.5 px-2.5 text-right">Incertidumbre ±U (k=2)</th>
                                                <th className="py-1.5 px-2.5 text-center">Caducidad</th>
                                                <th className="py-1.5 px-2.5 text-center">Trazabilidad</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200">
                                            {resultadosCanales.map(({ channel, mrc }) => (
                                                <tr key={channel.id}>
                                                    <td className="py-1.5 px-2.5 font-semibold">
                                                        {channel.nombreSensor} ({mrc.gas})
                                                    </td>
                                                    <td className="py-1.5 px-2.5">{mrc.marca}</td>
                                                    <td className="py-1.5 px-2.5 font-mono">{mrc.lote}</td>
                                                    <td className="py-1.5 px-2.5 text-right font-mono">
                                                        {mrc.valorCertificado} {mrc.unidadSI}
                                                    </td>
                                                    <td className="py-1.5 px-2.5 text-right font-mono">
                                                        ±{mrc.incertidumbreU} {mrc.unidadSI}
                                                    </td>
                                                    <td className="py-1.5 px-2.5 text-center font-mono">
                                                        {mrc.caducidad}
                                                    </td>
                                                    <td className="py-1.5 px-2.5 text-center font-semibold">
                                                        {mrc.trazabilidad}
                                                    </td>
                                                </tr>
                                            ))}
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {/* Bloque 4: Resultados de Diagnóstico y Calibración */}
                            <div className="mt-5">
                                <h3 className="font-bold uppercase text-[11px] tracking-wider text-slate-700 mb-2">
                                    4. Resultados de Diagnóstico Inicial y Calibración (Método CEM QU-012)
                                </h3>
                                <div className="overflow-x-auto border border-slate-300 rounded-lg">
                                    <table className="w-full text-left border-collapse text-[11px]">
                                        <thead>
                                            <tr className="bg-slate-900 text-white">
                                                <th className="py-2 px-2">Sensor</th>
                                                <th className="py-2 px-2 text-right">Patrón SI</th>
                                                <th className="py-2 px-2 text-right bg-slate-800">Diag. SI</th>
                                                <th className="py-2 px-2 text-right bg-slate-800">Error Inicial</th>
                                                <th className="py-2 px-2 text-right">M1 (SI)</th>
                                                <th className="py-2 px-2 text-right">M2 (SI)</th>
                                                <th className="py-2 px-2 text-right">M3 (SI)</th>
                                                <th className="py-2 px-2 text-right font-bold">Promedio Lp</th>
                                                <th className="py-2 px-2 text-right font-bold">Error Prom.</th>
                                                <th className="py-2 px-2 text-right bg-emerald-900">±U (k=2)</th>
                                            </tr>
                                        </thead>
                                        <tbody className="divide-y divide-slate-200">
                                            {resultadosCanales.map(({ channel, mrc, calc }) => {
                                                const dec = channel.decimalesReporte;
                                                return (
                                                    <tr key={channel.id}>
                                                        <td className="py-2 px-2 font-bold">
                                                            {channel.nombreSensor}
                                                            <span className="block text-[9px] font-normal text-slate-500">
                                                                ({channel.unidadSI})
                                                            </span>
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono">
                                                            {mrc.valorCertificado}
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono bg-slate-50">
                                                            {calc.diagSI.toFixed(dec)}
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono bg-slate-50">
                                                            {calc.errorInicial >= 0 ? '+' : ''}
                                                            {calc.errorInicial.toFixed(dec)}
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono">
                                                            {calc.l1SI.toFixed(dec)}
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono">
                                                            {calc.l2SI.toFixed(dec)}
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono">
                                                            {calc.l3SI.toFixed(dec)}
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono font-bold">
                                                            {calc.lp.toFixed(dec)}
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono font-bold">
                                                            {calc.errorPromedio >= 0 ? '+' : ''}
                                                            {calc.errorPromedio.toFixed(dec)}
                                                        </td>
                                                        <td className="py-2 px-2 text-right font-mono font-bold text-emerald-900 bg-emerald-50/60">
                                                            ±{calc.U.toFixed(2)}
                                                        </td>
                                                    </tr>
                                                );
                                            })}
                                        </tbody>
                                    </table>
                                </div>
                            </div>

                            {/* Equivalencias de unidades (exactas de 6_Cert R20) */}
                            <div className="mt-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 bg-slate-100 border border-slate-300 rounded-lg px-3 py-2 text-[10px] text-slate-700 font-medium">
                                <span>
                                    <strong>Equivalentes de Unidades de medida:</strong> µmol/mol = ppm &nbsp;•&nbsp; cmol/mol = %VOL
                                </span>
                                <span>
                                    <strong>Magnitud calibrada:</strong> Fracción molar de cantidad de sustancia
                                </span>
                            </div>

                            {/* Notas Normativas Oficiales (exactas de 6_Cert FM78.1_0) */}
                            <div className="mt-3 bg-slate-50 border border-slate-200 rounded-lg p-3 text-[10px] text-slate-600 space-y-1 leading-relaxed">
                                <p className="font-bold text-slate-800">Notas:</p>
                                <p>
                                    <strong>1)</strong> Referencias en sus versiones vigentes: <em>"SHIB 09-30 Calibrating and Testing Direct-Reading Portable Gas Monitors - OSHA"</em> y <em>CEM QU-012 "Procedimiento para la calibración de detectores de gas de uno o más componentes, edición digital 1"</em>.{' '}
                                    <strong>2)</strong> Las unidades de medida son consistentes con el Sistema Internacional de Unidades (SI).{' '}
                                    <strong>3)</strong> El método de calibración utilizado: Comparación Directa, determinando el promedio de 3 mediciones y el error promedio de esas 3 mediciones.{' '}
                                    <strong>4)</strong> Es responsabilidad del usuario la adecuada manipulación del detector de gases, la interpretación y uso de los resultados, la planificación sistemática de la calibración y realizar pruebas de verificación antes de cada uso.
                                </p>
                                <p>
                                    <strong>5)</strong> La incertidumbre ±U se estima con base en la guía <em>JCGM-100:2008 (GUM)</em> usando un factor de cobertura <em>k = 2</em>, el cual representa un nivel de confianza del 95.45%.{' '}
                                    <strong>6)</strong> Los resultados se relacionan solamente con el equipo sometido a calibración y son válidos en las condiciones especificadas.{' '}
                                    <strong>7)</strong> La trazabilidad metrológica está referenciada a patrones nacionales reconocidos (CENAM).{' '}
                                    <strong>8)</strong> Las cifras se redondean para presentar consistencia en los resultados.
                                </p>
                                {certHash && (
                                    <p className="font-mono text-[9px] text-slate-500 pt-1 border-t border-slate-200">
                                        <strong>Integridad SHA-256:</strong> {certHash}
                                    </p>
                                )}
                            </div>

                            {/* Firmas y Código QR Real */}
                            <div className="mt-6 pt-5 border-t border-slate-300 flex flex-col sm:flex-row items-center justify-between gap-6">
                                <div className="grid grid-cols-2 gap-8 flex-1 w-full text-center text-xs">
                                    <div>
                                        <div className="h-10 flex items-end justify-center font-serif italic text-slate-700 text-sm">
                                            {order.firmas.tecnico}
                                        </div>
                                        <div className="border-t border-slate-400 pt-1 font-bold text-slate-900">
                                            {order.firmas.tecnico}
                                        </div>
                                        <div className="text-[10px] text-slate-500">
                                            {order.firmas.puestoTecnico} • RESPONSABLE DE LA CALIBRACIÓN
                                        </div>
                                    </div>
                                    <div>
                                        <div className="h-10 flex items-end justify-center font-serif italic text-slate-700 text-sm">
                                            {order.firmas.gerente}
                                        </div>
                                        <div className="border-t border-slate-400 pt-1 font-bold text-slate-900">
                                            {order.firmas.gerente}
                                        </div>
                                        <div className="text-[10px] text-slate-500">
                                            {order.firmas.puestoGerente} • REVISA Y APRUEBA
                                        </div>
                                    </div>
                                </div>

                                <div className="flex items-center gap-3 bg-slate-50 p-2.5 rounded-xl border border-slate-200 shrink-0">
                                    <div
                                        className="w-20 h-20 bg-white p-1 border border-slate-300 rounded flex items-center justify-center [&>svg]:w-full [&>svg]:h-full"
                                        dangerouslySetInnerHTML={{ __html: qrSvg }}
                                    />
                                    <div className="text-[10px] text-slate-600 max-w-[155px]">
                                        <span className="font-bold text-slate-900 block">Verificación Digital QR</span>
                                        Escanee para validar autenticidad del folio{' '}
                                        <strong className="font-mono text-slate-900">{order.folio}</strong> en línea.
                                    </div>
                                </div>
                            </div>

                            {/* Pie de página institucional oficial Enjoy Safety (6_Cert R24-R25) */}
                            <div className="mt-5 pt-3 border-t border-slate-200 text-center space-y-1">
                                <p className="text-[9px] text-slate-500 italic">
                                    El presente documento no debe ser reproducido o alterado en forma parcial o total sin la autorización expresa y por escrito de ENJOY SAFETY S.A. de C.V.
                                </p>
                                <p className="text-[9px] font-semibold text-slate-700">
                                    ENJOY SAFETY S.A. de C.V. • BUGAMBILIAS 108, COL. VILLA DE LAS FLORES 2DA SEC., C.P. 55710, COACALCO DE BERRIOZÁBAL, EDO. DE MÉX. • TEL. (55) 5898 2121 • miguel.barrera@enjoysafety.com.mx
                                </p>
                            </div>
                        </div>
                    </div>
                )}

                {/* PESTAÑA GUÍA TÉCNICA Y MODO MANTENIMIENTO DEL EQUIPO */}
                {activeTab === 'guia' && (
                    <div className="space-y-6">
                        <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-6">
                            <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                                <div>
                                    <span className="text-xs font-mono font-semibold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-md border border-indigo-200">
                                        GUÍA TÉCNICA DE OPERACIÓN Y MANTENIMIENTO
                                    </span>
                                    <h2 className="text-xl font-bold text-slate-900 mt-2">
                                        {guiaEquipo
                                            ? guiaEquipo.titulo
                                            : `Instrucciones Técnicas — ${order.equipo.marca} ${order.equipo.modelo}`}
                                    </h2>
                                    <p className="text-sm text-slate-500">
                                        Procedimiento paso a paso para ingresar al modo mantenimiento, menú técnico y ajuste Cero/Span del equipo S/N{' '}
                                        <strong className="font-mono text-slate-700">{order.equipo.serie}</strong>.
                                    </p>
                                </div>
                                <div className="flex flex-wrap items-center gap-2">
                                    {(order.equipo.manualUrl || guiaEquipo?.manualUrl) && (
                                        <a
                                            href={order.equipo.manualUrl || guiaEquipo.manualUrl}
                                            target="_blank"
                                            rel="noreferrer"
                                            className="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-800 border border-indigo-200 text-xs font-bold"
                                        >
                                            <BookOpen className="w-3.5 h-3.5" />
                                            <span>Manual del Fabricante</span>
                                            <ExternalLink className="w-3 h-3" />
                                        </a>
                                    )}
                                    <a
                                        href="/admin/guia-equipos"
                                        className="flex items-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold"
                                    >
                                        <Wrench className="w-3.5 h-3.5 text-emerald-400" />
                                        <span>Administrar Guías en Filament</span>
                                    </a>
                                </div>
                            </div>

                            {guiaEquipo ? (
                                <>
                                    {/* Tarjetas de Parámetros Rápidos */}
                                    <div className="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                                        <div className="bg-amber-50/70 border border-amber-200 rounded-xl p-4">
                                            <div className="flex items-center gap-1.5 text-amber-800 font-bold mb-1">
                                                <KeyRound className="w-4 h-4 text-amber-600" />
                                                <span>PIN / Secuencia de Acceso</span>
                                            </div>
                                            <div className="font-mono font-bold text-slate-900 text-sm">
                                                {order.equipo.codigoAccesoPersonalizado || guiaEquipo.codigoAcceso || 'Sin PIN configurado'}
                                            </div>
                                        </div>
                                        <div className="bg-sky-50/70 border border-sky-200 rounded-xl p-4">
                                            <div className="flex items-center gap-1.5 text-sky-800 font-bold mb-1">
                                                <Wind className="w-4 h-4 text-sky-600" />
                                                <span>Flujo de Gas Recomendado</span>
                                            </div>
                                            <div className="font-mono font-bold text-slate-900 text-sm">
                                                {guiaEquipo.flujoRecomendado || 'Según fabricante'}
                                            </div>
                                        </div>
                                        <div className="bg-emerald-50/70 border border-emerald-200 rounded-xl p-4">
                                            <div className="flex items-center gap-1.5 text-emerald-800 font-bold mb-1">
                                                <Clock className="w-4 h-4 text-emerald-600" />
                                                <span>Tiempo de Estabilización</span>
                                            </div>
                                            <div className="font-mono font-bold text-slate-900 text-sm">
                                                {guiaEquipo.tiempoEstabilizacionSeg ? `${guiaEquipo.tiempoEstabilizacionSeg} segundos` : '60 segundos'}
                                            </div>
                                        </div>
                                    </div>

                                    {/* Pasos Modo Mantenimiento vs Pasos Calibración */}
                                    <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                                        <div className="border border-slate-200 rounded-xl p-5 bg-slate-50/60">
                                            <h3 className="font-bold text-sm text-slate-900 mb-3 flex items-center gap-2">
                                                <span className="w-6 h-6 rounded-lg bg-slate-900 text-emerald-400 flex items-center justify-center text-xs font-mono font-bold">
                                                    1
                                                </span>
                                                Ingreso a Modo Mantenimiento / Menú Técnico
                                            </h3>
                                            <ol className="space-y-2.5 text-xs text-slate-700">
                                                {(guiaEquipo.pasosModoMantenimiento || []).map((paso, idx) => (
                                                    <li key={idx} className="flex gap-2.5 bg-white p-3 rounded-lg border border-slate-200">
                                                        <span className="w-5 h-5 rounded-full bg-emerald-100 text-emerald-800 font-mono font-bold flex items-center justify-center shrink-0 text-[11px]">
                                                            {idx + 1}
                                                        </span>
                                                        <span className="leading-relaxed">{paso}</span>
                                                    </li>
                                                ))}
                                            </ol>
                                        </div>

                                        <div className="border border-slate-200 rounded-xl p-5 bg-slate-50/60">
                                            <h3 className="font-bold text-sm text-slate-900 mb-3 flex items-center gap-2">
                                                <span className="w-6 h-6 rounded-lg bg-emerald-600 text-white flex items-center justify-center text-xs font-mono font-bold">
                                                    2
                                                </span>
                                                Procedimiento de Calibración (Cero y Span)
                                            </h3>
                                            <ol className="space-y-2.5 text-xs text-slate-700">
                                                {(guiaEquipo.pasosCalibracion || []).map((paso, idx) => (
                                                    <li key={idx} className="flex gap-2.5 bg-white p-3 rounded-lg border border-slate-200">
                                                        <span className="w-5 h-5 rounded-full bg-sky-100 text-sky-800 font-mono font-bold flex items-center justify-center shrink-0 text-[11px]">
                                                            {idx + 1}
                                                        </span>
                                                        <span className="leading-relaxed">{paso}</span>
                                                    </li>
                                                ))}
                                            </ol>
                                        </div>
                                    </div>

                                    {guiaEquipo.advertencias && (
                                        <div className="bg-amber-50 border border-amber-300 rounded-xl p-4 text-xs text-amber-900 flex items-start gap-3">
                                            <AlertTriangle className="w-5 h-5 text-amber-600 shrink-0 mt-0.5" />
                                            <div>
                                                <strong className="block font-bold mb-0.5">Advertencias Técnicas y Precauciones de Operación</strong>
                                                <p className="leading-relaxed">{guiaEquipo.advertencias}</p>
                                            </div>
                                        </div>
                                    )}
                                </>
                            ) : (
                                <div className="bg-slate-50 border border-dashed border-slate-300 rounded-xl p-6 text-center text-xs text-slate-600">
                                    No existe una guía estándar registrada para{' '}
                                    <strong>{order.equipo.marca} {order.equipo.modelo}</strong>. Puede crearla en{' '}
                                    <a href="/admin/guia-equipos/create" className="text-emerald-700 font-bold underline">
                                        Filament → Guías de Mantenimiento
                                    </a>{' '}
                                    o registrar notas específicas para esta unidad abajo.
                                </div>
                            )}

                            {/* Notas y PIN específicos de esta unidad (Editables y persistentes en BD) */}
                            <div className="bg-slate-50 border border-slate-200 rounded-xl p-5 space-y-3 text-xs">
                                <div className="flex items-center justify-between">
                                    <h3 className="font-bold text-sm text-slate-900">
                                        Notas e Instrucciones Específicas de esta Unidad (S/N {order.equipo.serie})
                                    </h3>
                                    <span className="text-[11px] text-slate-500">
                                        Use «Guardar en BD» en la barra superior para persistir cambios
                                    </span>
                                </div>
                                <div className="grid grid-cols-1 md:grid-cols-2 gap-3">
                                    <div>
                                        <label className="block text-slate-600 font-medium mb-1">
                                            PIN / Clave Personalizada (opcional, sobrescribe el PIN de fábrica)
                                        </label>
                                        <input
                                            type="text"
                                            value={order.equipo.codigoAccesoPersonalizado || ''}
                                            placeholder={guiaEquipo?.codigoAcceso || 'Ej: PIN 1234'}
                                            onChange={(e) =>
                                                setOrder({
                                                    ...order,
                                                    equipo: {
                                                        ...order.equipo,
                                                        codigoAccesoPersonalizado: e.target.value,
                                                    },
                                                })
                                            }
                                            className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg font-mono"
                                        />
                                    </div>
                                    <div>
                                        <label className="block text-slate-600 font-medium mb-1">
                                            URL de Manual / Ficha Técnica Específica (opcional)
                                        </label>
                                        <input
                                            type="url"
                                            value={order.equipo.manualUrl || ''}
                                            placeholder={guiaEquipo?.manualUrl || 'https://...'}
                                            onChange={(e) =>
                                                setOrder({
                                                    ...order,
                                                    equipo: {
                                                        ...order.equipo,
                                                        manualUrl: e.target.value,
                                                    },
                                                })
                                            }
                                            className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg"
                                        />
                                    </div>
                                    <div className="md:col-span-2">
                                        <label className="block text-slate-600 font-medium mb-1">
                                            Instrucciones / Observaciones de Mantenimiento de este Detector
                                        </label>
                                        <textarea
                                            rows={3}
                                            value={order.equipo.instruccionesMantenimiento || ''}
                                            placeholder="Ej: Requiere adaptador de calibración específico, drenar trampa de humedad antes de aplicar gas..."
                                            onChange={(e) =>
                                                setOrder({
                                                    ...order,
                                                    equipo: {
                                                        ...order.equipo,
                                                        instruccionesMantenimiento: e.target.value,
                                                    },
                                                })
                                            }
                                            className="w-full px-3 py-2 bg-white border border-slate-300 rounded-lg"
                                        />
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                )}

                {/* PESTAÑA 7: CATÁLOGOS MAESTROS Y ACCESO AL ASISTENTE ETL */}
                {activeTab === 'etl' && (
                    <div className="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 space-y-6">
                        <div className="flex flex-col sm:flex-row sm:items-center justify-between gap-4 pb-4 border-b border-slate-100">
                            <div>
                                <span className="text-xs font-mono font-semibold text-slate-700 bg-slate-100 px-2.5 py-1 rounded-md border border-slate-300">
                                    MIGRACIÓN DE DATOS LEGADOS • BD1 & BD2
                                </span>
                                <h2 className="text-xl font-bold text-slate-900 mt-2">
                                    Catálogos Maestros Activos y Asistente ETL Interactivo
                                </h2>
                                <p className="text-sm text-slate-500">
                                    Use el Asistente ETL completo para auditar, limpiar y cargar hojas BD1 y BD2 desde Excel (.xlsx/.csv) directo a la base de datos.
                                </p>
                            </div>
                            <div className="flex items-center gap-2">
                                <a
                                    href="/etl"
                                    className="flex items-center gap-2 px-4 py-2.5 bg-slate-900 hover:bg-slate-800 text-white rounded-xl text-xs font-bold shadow-sm transition-colors"
                                >
                                    <Database className="w-4 h-4 text-emerald-400" />
                                    <span>Abrir Asistente ETL Completo</span>
                                </a>
                                <button
                                    onClick={copyMigrationScript}
                                    className="flex items-center gap-2 px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white rounded-xl text-xs font-bold shadow-sm transition-colors cursor-pointer"
                                >
                                    {copiedSql ? <Check className="w-4 h-4" /> : <Copy className="w-4 h-4" />}
                                    <span>{copiedSql ? 'Script Copiado' : 'Copiar Script Python'}</span>
                                </button>
                            </div>
                        </div>

                        <div className="grid grid-cols-1 md:grid-cols-3 gap-4 text-xs">
                            <div className="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <div className="text-slate-500">Clientes en Base de Datos (BD1)</div>
                                <div className="text-2xl font-bold text-slate-900 mt-1">
                                    {stats.clientesCount} Clientes
                                </div>
                                <p className="text-slate-500 mt-1">
                                    Normalización de RFC, Razón Social y Dirección fiscal administrable en Filament.
                                </p>
                            </div>
                            <div className="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <div className="text-slate-500">Contactos en Base de Datos (BD2)</div>
                                <div className="text-2xl font-bold text-slate-900 mt-1">
                                    {stats.contactosCount} Contactos
                                </div>
                                <p className="text-slate-500 mt-1">
                                    Deduplicación automática por correo electrónico y vínculo 1:N hacia clientes.
                                </p>
                            </div>
                            <div className="bg-slate-50 p-4 rounded-xl border border-slate-200">
                                <div className="text-slate-500">Cilindros Patrón Vigentes</div>
                                <div className="text-2xl font-bold text-emerald-700 mt-1">
                                    {stats.mrcVigentesCount} Lotes MRC
                                </div>
                                <p className="text-slate-500 mt-1">
                                    Trazabilidad CENAM con bloqueo automático de lotes caducados.
                                </p>
                            </div>
                        </div>
                    </div>
                )}
            </main>
        </div>
    );
}

const el = document.getElementById('lims-workbench-root');
if (el) {
    createRoot(el).render(
        <WorkbenchApp
            initialData={window.__LIMS_INITIAL_DATA__}
            initialTab={window.__LIMS_INITIAL_TAB__}
        />
    );
}
