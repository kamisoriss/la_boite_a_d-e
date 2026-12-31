import { ComponentFixture, TestBed } from '@angular/core/testing';
import { Table_dispo } from './table_dispo';

describe('Table_dispo', () => {
  let component: Table_dispo;
  let fixture: ComponentFixture<Table_dispo>;

  beforeEach(async () => {
    await TestBed.configureTestingModule({
      imports: [Table_dispo],
    }).compileComponents();

    fixture = TestBed.createComponent(Table_dispo);
    component = fixture.componentInstance;
    await fixture.whenStable();
  });

  it('should create', () => {
    expect(component).toBeTruthy();
  });
});
