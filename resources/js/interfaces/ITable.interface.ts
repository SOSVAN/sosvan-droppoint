export interface ITable {
    headers: ITableHeader[],
    rows: ITableRow[],
}
export interface ITableHeader {
    key: string
    value: string
}
export interface ITableRow {
    key: string
}
