import React, { useState } from 'react';
import { HiFilter, HiSortAscending, HiChevronUp, HiChevronDown } from 'react-icons/hi';

const mockExams = Array(7).fill({
  name: 'Ahmed Benali', cc1: 15.25, cc2: 18.25, cc3: 17, efm: 20, moyenne: 18,
});

const SurveillantExamensPage: React.FC = () => {
  const [filiere, setFiliere] = useState('');
  const [groupe, setGroupe] = useState('');
  const [module, setModule] = useState('');

  return (
    <div>
      <div className="mb-6">
        <h1 className="text-2xl font-bold text-gray-900">Examens & notes</h1>
        <p className="text-sm text-gray-500">Tableau de bord / Académique / Examens & notes</p>
      </div>

      <div className="bg-white border border-gray-200 rounded-xl">
        <div className="flex items-center justify-between px-6 pt-5 pb-4">
          <h2 className="text-lg font-semibold text-gray-900">Examens & notes</h2>
          <div className="flex items-center gap-3">
            <button className="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50"><HiFilter className="h-4 w-4" /> Filter</button>
            <button className="flex items-center gap-2 px-4 py-2 border border-gray-200 rounded-lg text-sm text-gray-600 hover:bg-gray-50"><HiSortAscending className="h-4 w-4" /> Sort By A-Z</button>
          </div>
        </div>
        <div className="flex items-center gap-4 px-6 pb-4 flex-wrap">
          <div className="flex items-center gap-2"><span className="text-sm text-gray-600">Filières</span>
            <select value={filiere} onChange={e => setFiliere(e.target.value)} className="text-sm border border-gray-200 rounded-lg px-3 py-1.5"><option>Infrastructure</option></select></div>
          <div className="flex items-center gap-2"><span className="text-sm text-gray-600">Groupes</span>
            <select value={groupe} onChange={e => setGroupe(e.target.value)} className="text-sm border border-gray-200 rounded-lg px-3 py-1.5"><option>INF-201</option></select></div>
          <div className="flex items-center gap-2"><span className="text-sm text-gray-600">Modules</span>
            <select value={module} onChange={e => setModule(e.target.value)} className="text-sm border border-gray-200 rounded-lg px-3 py-1.5"><option>Base de Données</option></select></div>
        </div>
        <table className="w-full">
          <thead><tr className="bg-gray-50/50 border-y border-gray-100">
            <th className="w-10 px-4 py-3"><input type="checkbox" className="rounded border-gray-300 text-primary-600" /></th>
            {['Stagiaire','CC1','CC2','CC3','EFM','Moyenne'].map(c => (
              <th key={c} className="px-4 py-3 text-left text-sm font-semibold text-gray-700"><span className="inline-flex items-center">{c}
                <span className="inline-flex flex-col ml-1 -space-y-1"><HiChevronUp className="h-3 w-3 text-gray-300"/><HiChevronDown className="h-3 w-3 text-gray-300"/></span>
              </span></th>
            ))}
          </tr></thead>
          <tbody className="divide-y divide-gray-50">
            {mockExams.map((s, i) => (
              <tr key={i} className="hover:bg-gray-50/50">
                <td className="px-4 py-3.5"><input type="checkbox" className="rounded border-gray-300 text-primary-600" /></td>
                <td className="px-4 py-3.5 text-sm text-gray-900 font-medium">{s.name}</td>
                <td className="px-4 py-3.5 text-sm text-gray-600">{s.cc1}</td>
                <td className="px-4 py-3.5 text-sm text-gray-600">{s.cc2}</td>
                <td className="px-4 py-3.5 text-sm text-gray-600">{s.cc3}</td>
                <td className="px-4 py-3.5 text-sm text-gray-600">{s.efm}</td>
                <td className="px-4 py-3.5 text-sm font-semibold text-gray-900">{s.moyenne}</td>
              </tr>
            ))}
          </tbody>
        </table>
        <div className="flex items-center justify-end px-6 py-4 border-t border-gray-100">
          <div className="flex items-center gap-1">
            <button className="px-3 py-1 text-sm text-gray-500">Pre</button>
            <button className="px-3 py-1 text-sm bg-primary-600 text-white rounded-lg">1</button>
            <button className="px-3 py-1 text-sm text-gray-500">2</button>
            <button className="px-3 py-1 text-sm text-primary-600">Next</button>
          </div>
        </div>
      </div>
    </div>
  );
};

export default SurveillantExamensPage;
