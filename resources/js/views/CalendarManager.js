import { Calendar } from '@fullcalendar/core'
import dayGridPlugin from '@fullcalendar/daygrid'
import timeGridPlugin from '@fullcalendar/timegrid'
import interactionPlugin from '@fullcalendar/interaction'

export class CalendarManager {
  constructor() {
    this.calendarEl = document.getElementById('calendar');
  }

  run() {
    if (!this.calendarEl) {
      return;
    }

    const calendar = this.#createCalendar();
    document.addEventListener('DOMContentLoaded', async () => {
      calendar.render();
      const holidays = await this.#fetchHolidays();
      calendar.addEventSource(holidays);
    });
  }

  #createCalendar() {
    return new Calendar(this.calendarEl, {
      plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
      timeZone: "Asia/Tokyo",
      locale: 'ja',
      initialView: 'dayGridMonth',
      contentHeight: 500,
      weekends: true,
      scrollTime: "08:00:00",
      dayMaxEvents: true,

      buttonText: {
        dayGridMonth: '月',
        timeGridWeek: '週',
        timeGridDay: '日'
      },

      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },

      eventTimeFormat: {
        hour: '2-digit',
        minute: '2-digit',
        hour12: false
      },

      dateClick: function (info) {
        this.changeView('timeGridDay', info.date)
      },

      dayCellContent: function (arg) {
        if (arg.view.type === 'dayGridMonth') {
          return arg.date.getDate()
        }
      },

      events: async (info, successCallback) => {
        const start = new Date(info.startStr).toISOString();
        const end = new Date(info.endStr).toISOString();

        const response = await fetch(`/reservation/fetch?start=${start}&end=${end}`);
        const reservationsJson = await response.json();
        console.log(reservationsJson);

        const result = reservationsJson
          .map(reservationJson => {
            let className = '';

            switch (reservationJson.status) {
              case 'pending':
                className = 'event-pending';
                break;
              case 'approved':
                className = 'event-approved';
                break;
            }

            const startTime = this.#convertToJst(reservationJson.start);
            const endTime = this.#convertToJst(reservationJson.end);

            return {
              title: `${startTime.getHours()}-${endTime.getHours()}時 ${reservationJson.title}`,
              start: this.#formatDate(startTime),
              end: this.#formatDate(endTime),
              classNames: [className]
            }
          });

        successCallback(result);
      },
    });
  }

  async #fetchHolidays() {
    const response = await fetch('https://holidays-jp.github.io/api/v1/date.json');
    const data = await response.json();

    const holidays = Object.keys(data).map(date => ({
      // title: data[date],   // 祝日名を表示する場合はコメントアウトを外す
      start: date,
      display: 'background',
      classNames: ['holiday']
    }));
    return holidays;
  }

  #convertToJst(isoUtcDateString) {
    const isoUtcDate = new Date(isoUtcDateString);
    const jst = isoUtcDate.toLocaleString('ja-JP', { timeZone: 'Asia/Tokyo' });
    return new Date(jst);
  }

  #formatDate(date) {
    const yyyy = date.getFullYear();
    const mm = String(date.getMonth() + 1).padStart(2, '0');
    const dd = String(date.getDate()).padStart(2, '0');
    const hh = String(date.getHours()).padStart(2, '0');
    const ii = String(date.getMinutes()).padStart(2, '0');

    return `${yyyy}-${mm}-${dd} ${hh}:${ii}`;
  }
}
