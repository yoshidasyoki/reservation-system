// import { ReservationSender } from "../models/ReservationSender.js";
import { CalendarManager } from '../views/CalendarManager.js';
import { Confirm } from '../views/Confirm.js';
import { ClipboardCopy } from '../views/ClipboardCopy.js';

export class AppController {
  constructor() {
    this.calendarManager = new CalendarManager();
    this.confirm = new Confirm();
    this.clipboardCopy = new ClipboardCopy();
  }

  run() {
    this.confirm.run();
    this.calendarManager.run();
    this.clipboardCopy.clipboard();
  }
}
