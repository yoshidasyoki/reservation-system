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

        const response = await fetch(`/reservation/fetch/rsv?start=${start}&end=${end}`);
        const rsvsJson = await response.json();

        const result = rsvsJson
        .sort((a, b) => new Date(a.start) - new Date(b.start))
        .map(rsvJson => {
          let className = '';

          switch (rsvJson.status) {
            case 'pending':
              className = 'event-pending';
              break;
            case 'approved':
              className = 'event-approved';
              break;
          }

          const startTime = rsvJson.start.substring(11, 13);
          const endTime = rsvJson.end.substring(11, 13);

          return {
            title: `${startTime}-${endTime}時 ${rsvJson.title}`,
            start: rsvJson.start,
            end: rsvJson.end,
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
}
