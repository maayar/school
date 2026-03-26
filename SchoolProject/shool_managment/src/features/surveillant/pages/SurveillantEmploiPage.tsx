import React from 'react';

const days = ['Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi'];
const timeSlots = [
  { start: '08:30', end: '10:50' }, { start: '11:10', end: '13:20' },
  { start: '13:30', end: '15:50' }, { start: '16:10', end: '18:30' },
];
const mockData: Record<string, Record<number, { module: string; salle: string; formateur: string }>> = {
  lundi: { 0: { module: 'Algorithme', salle: 'Salle A1', formateur: 'Mohamed Alaoui' } },
  mercredi: { 0: { module: 'Français', salle: 'Salle C1', formateur: 'Sanae hatim' } },
  vendredi: { 0: { module: 'Front-end', salle: 'Info salle A1', formateur: 'Bilal omari' }, 2: { module: 'Algorithme', salle: 'Salle A1', formateur: 'Mohamed Alaoui' } },
  mardi: { 2: { module: 'Database', salle: 'Salle A2', formateur: 'Farid alamari' } },
};
const slotColors = ['border-l-primary-400 bg-primary-50/30', 'border-l-primary-400 bg-primary-50/30', 'border-l-emerald-400 bg-emerald-50/30', 'border-l-yellow-500 bg-yellow-50/30'];

const SurveillantEmploiPage: React.FC = () => (
  <div>
    <div className="mb-6">
      <h1 className="text-2xl font-bold text-gray-900">Emploi du temps</h1>
      <p className="text-sm text-gray-500">Tableau de bord / Emploi du temps</p>
    </div>
    <div className="bg-white border border-gray-200 rounded-xl">
      <div className="flex items-center gap-4 px-6 py-4">
        <h2 className="text-lg font-semibold text-gray-900">Time Table</h2>
        <button className="text-sm border border-primary-200 text-primary-600 rounded-full px-4 py-1.5 bg-white ml-4">Semaine : 10 - 14 Fév 2025</button>
      </div>
      <div className="overflow-x-auto">
        <table className="w-full border-collapse">
          <thead><tr className="bg-gray-50/50">
            <th className="px-4 py-3 text-left text-sm font-medium text-gray-500 w-24 border-b border-gray-100">Horaire</th>
            {days.map(d => <th key={d} className="px-4 py-3 text-center text-sm font-medium text-gray-500 border-b border-gray-100">{d}</th>)}
          </tr></thead>
          <tbody>
            {timeSlots.map((slot, si) => (
              <tr key={si} className="border-b border-gray-50">
                <td className="px-4 py-2 align-top"><div className="text-sm font-medium text-gray-700">{slot.start}</div><div className="text-xs text-gray-400">{slot.end}</div></td>
                {days.map(day => {
                  const e = mockData[day.toLowerCase()]?.[si];
                  return <td key={day} className="px-2 py-2 align-top" style={{ minWidth: 140, height: 120 }}>
                    {e && <div className={`rounded-lg p-3 h-full border-l-4 ${slotColors[si % slotColors.length]}`}>
                      <div className="text-sm font-bold text-gray-800 mb-1">{e.module}</div>
                      <div className="text-xs text-gray-500 mb-1">📎 {e.salle}</div>
                      <div className="text-xs text-gray-500">👤 {e.formateur}</div>
                    </div>}
                  </td>;
                })}
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </div>
  </div>
);

export default SurveillantEmploiPage;
