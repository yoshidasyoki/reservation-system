// import { ReservationSender } from "../models/ReservationSender.js";
import { CalendarManager } from '../views/CalendarManager.js';
import { Confirm } from '../views/Confirm.js';

export class AppController {
  constructor() {
    this.calendarManager = new CalendarManager();
    this.confirm = new Confirm();
  }

  run() {
    this.confirm.run();
    this.calendarManager.run();
  }
}
