// Siuntų punkto darbo laikas: kiekviena diena atskirai + pietų pertrauka.
// Senas formatas (mondayFriday / saturday / sunday, tekstas arba {from,to,closed}) skaitomas toliau.

export const WORK_DAYS = [
  'monday',
  'tuesday',
  'wednesday',
  'thursday',
  'friday',
  'saturday',
  'sunday',
] as const;

export type WorkDay = (typeof WORK_DAYS)[number];

export const WEEKDAYS: WorkDay[] = ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

export const DAY_LABELS: Record<WorkDay, string> = {
  monday: 'I',
  tuesday: 'II',
  wednesday: 'III',
  thursday: 'IV',
  friday: 'V',
  saturday: 'VI',
  sunday: 'VII',
};

export const CLOSED = '-';

export interface DayHours {
  closed: boolean;
  from: string;
  to: string;
}

export interface WorkHoursGroup {
  label: string;
  // "HH:MM – HH:MM", CLOSED arba null (nenurodyta)
  hours: string | null;
}

const pad = (time: string): string => {
  const match = /^(\d{1,2}):(\d{2})/.exec((time || '').trim());
  return match ? `${match[1].padStart(2, '0')}:${match[2]}` : '';
};

const parseWorkHours = (raw: unknown): Record<string, any> => {
  if (typeof raw === 'string') {
    try {
      return JSON.parse(raw) || {};
    } catch (e) {
      return {};
    }
  }
  return raw && typeof raw === 'object' ? (raw as Record<string, any>) : {};
};

// Bet kurio formato reikšmė -> "HH:MM - HH:MM", "-" (nedirba) arba null (nenurodyta)
export const normalizeValue = (raw: unknown): string | null => {
  if (raw && typeof raw === 'object') {
    const value = raw as Record<string, any>;
    if (value.closed === true || value.closed === 1 || value.closed === '1') {
      return CLOSED;
    }
    const from = pad(String(value.from ?? ''));
    const to = pad(String(value.to ?? ''));
    return from && to ? `${from} - ${to}` : null;
  }

  if (typeof raw !== 'string') {
    return null;
  }

  const text = raw.trim();
  if (text === CLOSED) {
    return CLOSED;
  }

  const match = /^(\d{1,2}:\d{2})(?::\d{2})?\s*[-–]\s*(\d{1,2}:\d{2})(?::\d{2})?$/.exec(text);
  return match ? `${pad(match[1])} - ${pad(match[2])}` : null;
};

export const getDays = (raw: unknown): Record<WorkDay, string | null> => {
  const workHours = parseWorkHours(raw);
  const days = {} as Record<WorkDay, string | null>;

  WORK_DAYS.forEach((day) => {
    const isWeekday = WEEKDAYS.includes(day);
    const source = isWeekday && !(day in workHours) ? workHours.mondayFriday : workHours[day];
    days[day] = normalizeValue(source);
  });

  return days;
};

export const getLunch = (raw: unknown): string | null => {
  const value = normalizeValue(parseWorkHours(raw).lunch);
  return value === CLOSED ? null : value;
};

export const hasWorkHours = (raw: unknown): boolean =>
  Object.values(getDays(raw)).some((value) => value !== null);

// Sugrupuoja iš eilės einančias dienas su tuo pačiu darbo laiku: I–V, VI, VII
export const getGroups = (raw: unknown): WorkHoursGroup[] => {
  const days = getDays(raw);
  const groups: { from: WorkDay; to: WorkDay; value: string | null }[] = [];

  WORK_DAYS.forEach((day) => {
    const last = groups[groups.length - 1];
    if (last && last.value === days[day]) {
      last.to = day;
      return;
    }
    groups.push({ from: day, to: day, value: days[day] });
  });

  return groups.map((group) => ({
    label:
      group.from === group.to
        ? DAY_LABELS[group.from]
        : `${DAY_LABELS[group.from]}–${DAY_LABELS[group.to]}`,
    hours:
      group.value && group.value !== CLOSED ? group.value.replace(' - ', ' – ') : group.value,
  }));
};

export const toDayHours = (value: string | null): DayHours => {
  if (!value || value === CLOSED) {
    return { closed: value === CLOSED, from: '', to: '' };
  }
  const [from, to] = value.split(' - ');
  return { closed: false, from: from || '', to: to || '' };
};

export const fromDayHours = (day: DayHours): string =>
  day.closed || !day.from || !day.to ? CLOSED : `${day.from} - ${day.to}`;

// Tai, kas siunčiama į serverį iš profilio formos
export const buildPayload = (
  days: Record<WorkDay, DayHours>,
  lunch: { enabled: boolean; from: string; to: string },
): Record<string, string> => {
  const payload: Record<string, string> = {};

  WORK_DAYS.forEach((day) => {
    payload[day] = fromDayHours(days[day]);
  });

  payload.lunch = lunch.enabled && lunch.from && lunch.to ? `${lunch.from} - ${lunch.to}` : '';

  return payload;
};
