// import { Calendar } from '@fullcalendar/core'
// import dayGridPlugin from '@fullcalendar/daygrid'
// import timeGridPlugin from '@fullcalendar/timegrid'
// import interactionPlugin from '@fullcalendar/interaction'

// document.addEventListener('DOMContentLoaded', async function () {

//   const calendarEl = document.getElementById('calendar')

//   const calendar = new Calendar(calendarEl, {
//     plugins: [dayGridPlugin, timeGridPlugin, interactionPlugin],
//     timeZone: "Asia/Tokyo",
//     locale: 'ja',
//     initialView: 'dayGridMonth',
//     contentHeight: 500,
//     weekends: true,
//     scrollTime: "08:00:00",

//     buttonText: {
//       dayGridMonth: '月',
//       timeGridWeek: '週',
//       timeGridDay: '日'
//     },

//     headerToolbar: {
//       left: 'prev,next today',
//       center: 'title',
//       right: 'dayGridMonth,timeGridWeek,timeGridDay'
//     },

//     dateClick: function (info) {
//       calendar.changeView('timeGridDay', info.date)
//     },

//     dayCellContent: function (arg) {
//       if (arg.view.type === 'dayGridMonth') {
//     return arg.date.getDate()
//   }
//     },
//   })

//   calendar.render()

//   const response = await fetch('https://holidays-jp.github.io/api/v1/date.json');
//   const data = await response.json();

//   const holidays = Object.keys(data).map(date => ({

//     // title: data[date],   // 祝日名を表示する場合はコメントアウトを外す
//     start: date,
//     display: 'background',
//     classNames: ['holiday']
//   }))

//   calendar.addEventSource(holidays)
// })
